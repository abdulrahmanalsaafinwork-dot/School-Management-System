// ...existing code...
(function () {
    if (window.__CHATBOT_INIT) return;
    window.__CHATBOT_INIT = true;

    // compute base path for AJAX calls relative to this script file (fallback to /project/testing/)
    const _scriptSrc = (document.currentScript && document.currentScript.src) || "";
    let BASE_PATH = "/school-management-system/testing/";
    try {
        if (_scriptSrc) {
            const url = new URL(_scriptSrc, location.href);
            BASE_PATH = url.origin + url.pathname.substring(0, url.pathname.lastIndexOf("/") + 1);
        }
    } catch (err) {
        // fallback remains
    }

    const container = document.querySelector(".chatbot-container");
    if (!container) {
        console.log("ai_script.js: .chatbot-container not found — init skipped.");
        return;
    }

    // ====================== Helpers & scoped grabs ======================
    const chatBody = container.querySelector(".chat-body");
    const messageInput = container.querySelector(".message-input");
    const sendMessageButton = container.querySelector("#send-message");
    const fileInput = container.querySelector("#file-input");
    const fileUploadWrapper = container.querySelector(".file-upload-wrapper");
    const fileCancelButton = container.querySelector("#file-cancel");
    const emojiButton = container.querySelector("#emoji-picker");
    const chatbotToggler = container.querySelector("#chatbot-toggler");
    const closeChatbot = container.querySelector("#close-chatbot");
    const faqButton = container.querySelector("#faq-button"); // may be null on admin pages

    // API setup (keep your key here if required)
    const API_KEY = "AIzaSyDFs36uno2JbaewgGux1_WeLhP9kGdb2ec";
    const API_URL = `https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent`;

    // safe initialInputHeight in case messageInput is not present
    const initialInputHeight = messageInput ? messageInput.scrollHeight : 40;

    // create message element helper (scoped)
    const createMessageElement = (content, ...classes) => {
        const div = document.createElement("div");
        div.classList.add("message", ...classes);
        div.innerHTML = content;
        return div;
    };

    // Save chat history (to DB) - POSTs JSON to save_message.php (uses BASE_PATH)
    function saveChatHistory(userMsg, botMsg) {
        if (!userMsg && !botMsg) return;
        try {
            fetch(BASE_PATH + "save_message.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ user_message: userMsg, bot_response: botMsg })
            })
            .then(async res => {
                const txt = await res.text().catch(()=>null);
                console.log("SaveChatHistory response:", res.status, txt);
                return txt;
            })
            .catch(err => console.error("Save chat error:", err));
        } catch (err) {
            console.error("Save chat exception:", err);
        }
    }

    // If core UI pieces missing, stop here
    if (!chatBody || !messageInput) {
        console.log("ai_script.js: chat UI not complete in container — initialization skipped.");
        return;
    }

    // ====================== Full Chat Logic (scoped) ======================
    const userData = {
        message: null,
        file: {
            data: null,
            mime_type: null
        }
    };

    const chatHistory = [];

    // Generate bot response (calls external API)
    const generateBotResponse = async (incomingMessageDiv) => {
        const messageElement = incomingMessageDiv.querySelector(".message-text");

        // Add user to local history
        chatHistory.push({
            role: "user",
            parts: [
                { text: userData.message },
                ...(userData.file.data ? [{
                    inline_data: {
                        data: userData.file.data,
                        mime_type: userData.file.mime_type
                    }
                }] : [])
            ]
        });

        const requestOptions = {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "x-goog-api-key": API_KEY
            },
            body: JSON.stringify({
                contents: chatHistory
            })
        };

        try {
            const response = await fetch(API_URL, requestOptions);
            const data = await response.json();
            if (!response.ok) throw new Error((data && data.error && data.error.message) ? data.error.message : 'API error');

            const apiResponseText = (data?.candidates?.[0]?.content?.parts?.[0]?.text || "")
                .replace(/\*\*(.*?)\*\*/g, "$1")
                .replace(/^#+\s*/gm, "")
                .trim();

            messageElement.innerText = apiResponseText;

            // Add model response to local history
            chatHistory.push({
                role: "model",
                parts: [{ text: apiResponseText }]
            });

            // Save to DB (user + bot)
            saveChatHistory(userData.message, apiResponseText);

        } catch (error) {
            console.error("generateBotResponse error:", error);
            messageElement.innerText = error.message || "Error";
            messageElement.style.color = "#ff0000";
        } finally {
            // Reset file only, keep userData.message if you want conversation context preserved
            userData.file = { data: null, mime_type: null };
            incomingMessageDiv.classList.remove("thinking");
            chatBody.scrollTo({ top: chatBody.scrollHeight, behavior: "smooth" });
        }
    };

    // Handle outgoing message
    const handleOutgoingMessage = (e) => {
        if (e && e.preventDefault) e.preventDefault();
        userData.message = messageInput.value.trim();
        if (!userData.message && !userData.file.data) return;

        // Clear UI input
        messageInput.value = "";
        if (fileUploadWrapper) fileUploadWrapper.classList.remove("file-uploaded");
        messageInput.dispatchEvent(new Event("input"));

        // Build outgoing user message element
        const messageContent = `<div class="message-text"></div>
            ${userData.file.data ? `<img src="data:${userData.file.mime_type};base64,${userData.file.data}" class="attachment" />` : ""}`;
        const outgoingMessageDiv = createMessageElement(messageContent, "user-message");
        outgoingMessageDiv.querySelector(".message-text").textContent = userData.message;
        chatBody.appendChild(outgoingMessageDiv);
        chatBody.scrollTo({ top: chatBody.scrollHeight, behavior: "smooth" });

        // Simulate bot typing indicator then call API
        setTimeout(() => {
            const messageContent = `<svg class="bot-avatar" xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 1024 1024">
                      <path d="M738.3 287.6H285.7c-59 0-106.8 47.8-106.8 106.8v303.1c0 59 47.8 106.8 106.8 106.8h81.5v111.1c0 .7.8 1.1 1.4.7l166.9-110.6 41.8-.8h117.4l43.6-.4c59 0 106.8-47.8 106.8-106.8V394.5c0-59-47.8-106.9-106.8-106.9zM351.7 448.2c0-29.5 23.9-53.5 53.5-53.5s53.5 23.9 53.5 53.5-23.9 53.5-53.5 53.5-53.5-23.9-53.5-53.5zm157.9 267.1c-67.8 0-123.8-47.5-132.3-109h264.6c-8.6 61.5-64.5 109-132.3 109zm110-213.7c-29.5 0-53.5-23.9-53.5-53.5s23.9-53.5 53.5-53.5 53.5 23.9 53.5 53.5-23.9 53.5-53.5 53.5zM867.2 644.5V453.1h26.5c19.4 0 35.1 15.7 35.1 35.1v121.1c0 19.4-15.7 35.1-35.1 35.1h-26.5zM95.2 609.4V488.2c0-19.4 15.7-35.1 35.1-35.1h26.5v191.3h-26.5c-19.4 0-35.1-15.7-35.1-35.1zM561.5 149.6c0 23.4-15.6 43.3-36.9 49.7v44.9h-30v-44.9c-21.4-6.5-36.9-26.3-36.9-49.7 0-28.6 23.3-51.9 51.9-51.9s51.9 23.3 51.9 51.9z"></path>
                  </svg>
                    <div class="message-text">
                        <div class="thinking-indicator">
                            <div class="dot"></div>
                            <div class="dot"></div>
                            <div class="dot"></div>
                        </div>
                    </div>`;

            const incomingMessageDiv = createMessageElement(messageContent, "bot-message", "thinking");
            chatBody.appendChild(incomingMessageDiv);
            chatBody.scrollTo({ top: chatBody.scrollHeight, behavior: "smooth" });
            generateBotResponse(incomingMessageDiv);
        }, 600);
    };

    // Enter key (send)
    messageInput.addEventListener("keydown", (e) => {
        const userMessage = e.target.value.trim();
        if (e.key === "Enter" && userMessage && !e.shiftKey && window.innerWidth > 768) handleOutgoingMessage(e);
    });

    // Adjust input height
    messageInput.addEventListener("input", () => {
        messageInput.style.height = `${initialInputHeight}px`;
        messageInput.style.height = `${messageInput.scrollHeight}px`;
        const chatForm = container.querySelector(".chat-form");
        if (chatForm) chatForm.style.borderRadius = messageInput.scrollHeight > initialInputHeight ? "15px" : "32px";
    });

    // File upload change
    if (fileInput) {
        fileInput.addEventListener("change", () => {
            const file = fileInput.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (e) => {
                if (fileUploadWrapper) {
                    const imgEl = fileUploadWrapper.querySelector("img");
                    if (imgEl) imgEl.src = e.target.result;
                    fileUploadWrapper.classList.add("file-uploaded");
                }

                userData.file = {
                    data: e.target.result.split(",")[1],
                    mime_type: file.type
                };
                fileInput.value = "";
            };
            reader.readAsDataURL(file);
        });
    }

    // Cancel file
    if (fileCancelButton) {
        fileCancelButton.addEventListener("click", () => {
            if (fileUploadWrapper) {
                const imgEl = fileUploadWrapper.querySelector("img");
                if (imgEl) imgEl.src = "";
                fileUploadWrapper.classList.remove("file-uploaded");
            }
            userData.file = { data: null, mime_type: null };
        });
    }

    // ====================== Emoji Picker Setup (if present) ======================
    try {
        const picker = new EmojiMart.Picker({
            theme: "light",
            skinTonePosition: "none",
            previewPosition: "none",
            onEmojiSelect: (emoji) => {
                const { selectionStart: start, selectionEnd: end } = messageInput;
                messageInput.setRangeText(emoji.native, start, end, "end");
                messageInput.focus();
            }
        });

        const chatFooter = container.querySelector(".chat-footer");
        if (chatFooter) {
            chatFooter.appendChild(picker);
            picker.classList.remove("show");
            let pickerVisible = false;
            if (emojiButton) {
                emojiButton.addEventListener("click", () => {
                    pickerVisible = !pickerVisible;
                    picker.classList.toggle("show", pickerVisible);
                });
            }
            document.addEventListener("click", (e) => {
                if (!picker.contains(e.target) && e.target !== emojiButton) {
                    picker.classList.remove("show");
                    pickerVisible = false;
                }
            });
        }
    } catch (err) {
        // emoji mart not available or chat-footer missing — ignore
    }

    // ====================== Bindings ======================
    if (sendMessageButton) sendMessageButton.addEventListener("click", (e) => handleOutgoingMessage(e));
    const attachBtn = container.querySelector("#file-upload");
    if (attachBtn && fileInput) attachBtn.addEventListener("click", () => fileInput.click());
    if (chatbotToggler) chatbotToggler.addEventListener("click", () => {
        container.classList.toggle("open");
        const popup = container.querySelector(".chatbot-popup");
        if (popup) popup.setAttribute("aria-hidden", container.classList.contains("open") ? "false" : "true");
    });
    if (closeChatbot) closeChatbot.addEventListener("click", () => {
        container.classList.remove("open");
        const popup = container.querySelector(".chatbot-popup");
        if (popup) popup.setAttribute("aria-hidden", "true");
    });

    // ====================== FAQ Logic ======================
    let faqsData = {};

    // Inject small FAQ styles so they appear vertically
    const faqStyle = document.createElement("style");
    faqStyle.innerHTML = `
        .faq-btn { display:block; margin:10px auto; padding:8px 16px; border-radius:20px; background:#5350c4; color:#fff; font-size:14px; font-weight:500; cursor:pointer; border:none; transition:background .3s;}
        .faq-option { display:block; width:100%; margin:6px 0; padding:10px 14px; border-radius:8px; background:#f0f0ff; border:1px solid #800000; color:#333; font-size:14px; text-align:left; cursor:pointer; transition:all .3s;}
        .faq-option:hover { background:#800000; color:#fff; }
    `;
    document.head.appendChild(faqStyle);

    function renderOptions(options, type, category = null) {
        if (!options || options.length === 0) {
            const empty = createMessageElement('<div class="message-text">No options found.</div>', "bot-message");
            chatBody.appendChild(empty);
            return;
        }

        const containerDiv = document.createElement("div");
        containerDiv.classList.add("bot-message");

        let label = type === "category" ? "Please select a category:" : "Please select a question:";
        let html = `<div class="message-text"><strong>${label}</strong><br>`;
        options.forEach(opt => {
            if (type === "category") {
                html += `<button class="faq-option" data-type="category" data-value="${opt}">${opt}</button>`;
            } else if (type === "question") {
                html += `<button class="faq-option" data-type="question" data-category="${category}" data-value="${opt.question}">${opt.question}</button>`;
            }
        });
        html += "</div>";
        containerDiv.innerHTML = html;

        chatBody.appendChild(containerDiv);
        chatBody.scrollTo({ top: chatBody.scrollHeight, behavior: "smooth" });
    }

    // FAQ clicks: uses event delegation on chatBody
    chatBody.addEventListener("click", (e) => {
        // FAQ option selected (not the "more-btn")
        if (e.target.classList.contains("faq-option") && !e.target.classList.contains("more-btn")) {
            const type = e.target.dataset.type;
            const value = e.target.dataset.value;
            const category = e.target.dataset.category;

            // append user bubble showing the selected option
            const userDiv = createMessageElement(`<div class="message-text">${value}</div>`, "user-message");
            chatBody.appendChild(userDiv);

            // remove the bot's options container (so UI doesn't pile up)
            const parentBotMessage = e.target.closest(".bot-message");
            if (parentBotMessage) parentBotMessage.remove();

            if (type === "category") {
                // show list of questions in the category
                renderOptions(faqsData[value], "question", value);
            } else if (type === "question") {
                // find answer
                const found = (faqsData[category] || []).find(q => q.question === value);
                const answer = found ? found.answer : "Answer not found.";
                const botDiv = createMessageElement(`<div class="message-text">${answer}</div>`, "bot-message");
                chatBody.appendChild(botDiv);

                // add Q&A to chatHistory for AI context
                chatHistory.push({ role: "user", parts: [{ text: value }] });
                chatHistory.push({ role: "model", parts: [{ text: answer }] });

                // Save Q&A to DB too
                saveChatHistory(value, answer);

                // show More Questions button (bot-only)
                const moreDiv = createMessageElement(
                    `<div class="message-text"><button class="faq-option more-btn" data-type="more">➕ More Questions</button></div>`,
                    "bot-message"
                );
                chatBody.appendChild(moreDiv);
            }

            chatBody.scrollTo({ top: chatBody.scrollHeight, behavior: "smooth" });
        }

        // More Questions (bot-only button) clicked
        if (e.target.classList.contains("more-btn")) {
            renderOptions(Object.keys(faqsData), "category");
            chatBody.scrollTo({ top: chatBody.scrollHeight, behavior: "smooth" });
        }
    });

    // FAQ button to open categories
    if (faqButton) {
        faqButton.addEventListener("click", async () => {
            try {
                if (Object.keys(faqsData).length === 0) {
                    const res = await fetch(BASE_PATH + "get_faqs.php");
                    if (!res.ok) throw new Error("Failed to load FAQs: " + res.status);
                    faqsData = await res.json();
                    console.log("FAQs loaded:", faqsData);
                }
                renderOptions(Object.keys(faqsData), "category");
            } catch (err) {
                console.error("Error loading FAQs:", err);
                const errDiv = createMessageElement(`<div class="message-text">Unable to load FAQs. Try again later.</div>`, "bot-message");
                chatBody.appendChild(errDiv);
            }
        });
    }
})(); 
// ...existing code...