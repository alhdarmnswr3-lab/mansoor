document.addEventListener('DOMContentLoaded', () => {
    const chatBtn = document.getElementById('chatBtn');
    const chatWindow = document.getElementById('chatWindow');
    const closeChat = document.getElementById('closeChat');
    const chatInput = document.getElementById('chatInput');
    const sendBtn = document.getElementById('sendBtn');
    const chatMessages = document.getElementById('chatMessages');

    // Load State
    const savedState = localStorage.getItem('chatOpen');
    if (savedState === 'true') chatWindow.classList.add('active');

    // Toggle Chat Window
    function toggleChat() {
        chatWindow.classList.toggle('active');
        localStorage.setItem('chatOpen', chatWindow.classList.contains('active'));
        if (chatWindow.classList.contains('active')) {
            setTimeout(() => chatInput.focus(), 300);
        }
    }

    chatBtn.addEventListener('click', toggleChat);
    closeChat.addEventListener('click', toggleChat);

    // Send Message Logic
    async function sendMessage() {
        const text = chatInput.value.trim();
        if (text === '') return;

        // User Message
        outputMessage(text, 'user');
        chatInput.value = '';

        // Simulate AI Thinking
        showTypingIndicator();

        try {
            // 1. Try Remote API (Real Intelligence)
            const response = await fetch('chat_api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ message: text })
            });

            const data = await response.json();

            // Remove typing indicator just before showing result
            removeTypingIndicator();

            if (data.success) {
                // API Success
                outputMessage(data.reply, 'bot');
            } else {
                // API Failed (Missing Key or Error) -> Use Local Fallback
                console.warn('API Error, using fallback:', data.error);
                const localReply = getAIResponse(text);
                outputMessage(localReply, 'bot');
            }

        } catch (error) {
            // Network Error -> Use Local Fallback
            console.error('Network Error:', error);
            removeTypingIndicator();
            const localReply = getAIResponse(text);
            outputMessage(localReply, 'bot');
        }
    }

    sendBtn.addEventListener('click', sendMessage);
    chatInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') sendMessage();
    });



    // Helper: Knowledge Base (Regex-based)
    const knowledgeBase = [
        // Identity & Greetings
        { pattern: /^(من|مين)\s+(انت|إنت|أنت)/i, response: 'أنا **منصور GPT** 🤖، نموذج ذكاء اصطناعي خاص تم تدريبي لمساعدتك في البرمجة، التقنية، وخدمات شركة منصور الهدار.' },
        { pattern: /(صباح|مساء|مرحبا|هلا|سلام|هاي|hi|hello)/i, response: 'يا هلا! 👋 أتمنى لك يوماً مليئاً بالإنجازات والكود الخالي من الأخطاء (No Bugs)!' },
        { pattern: /(شكرا|يسلمو|thanks)/i, response: 'العفو! أنا هنا لخدمتك دائماً. 🌹' },

        // Mansour Al-Haddar
        { pattern: /(من هو|مين).*(منصور|الهدار|المدير|ceo)/i, response: '**المهندس منصور الهدار** هو العقل المدبر وراء هذا الكيان 🧠.\n\n🔸 **خبرته**: سنوات طويلة في هندسة البرمجيات.\n🔸 **رؤيته**: توطين التكنولوجيا وبناء أنظمة تضاهي العالمية.\n🔸 **شغفه**: الذكاء الاصطناعي والتحول الرقمي.' },

        // Tech Terms (Deep Learning, AI, etc)
        { pattern: /(deep learning|تعلم عميق)/i, response: '**التعلم العميق (Deep Learning)** هو تقنية تحاكي طريقة عمل الدماغ البشري 🧠:\n\n1. يتكون من "شبكات عصبية" (Neural Networks).\n2. يتعلم من كميات ضخمة من البيانات.\n3. يستخدم في: التعرف على الوجوه، القيادة الذاتية، وترجمة اللغات.' },
        { pattern: /(ai|ذكاء اصطناعي)/i, response: 'الذكاء الاصطناعي هو جعل الآلات تفكر! 🤖 يشمل:\n- **Machine Learning**: التعليم الآلي.\n- **Deep Learning**: الشبكات العصبية.\n- **NLP**: معالجة اللغات.' },

        // Programming Config
        { pattern: /(php|بي اتش بي)/i, response: '**PHP** هي لغة السيرفرات رقم 1! 🐘 تشغل 79% من الويب. سهلة وقوية.' },
        { pattern: /(python|بايثون)/i, response: '**Python** هي لغة العلماء والذكاء الاصطناعي 🐍. كودها بسيط جداً كأنك تكتب إنجليزي.' },
        { pattern: /(js|javascript|جافا سكربت)/i, response: '**JavaScript** هي كل شيء! ⚡ تستخدمها في المتصفح (React) وفي السيرفر (Node.js). لا غنى عنها.' },

        // General Questions (Why, How, What, Explain)
        { pattern: /^(ليش|ليه|لماذا|why)/i, response: 'سؤال فلسفي! 🤔 في التقنية، كل شيء له سبب منطقي (Logic). هل تبحث عن سبب مشكلة معينة؟' },
        { pattern: /^(كيف|شلون|how)/i, response: 'الكيفية تعتمد على الأدوات والمرحلة. 🛠️ حدد لي هدفك وسأرسم لك الطريق.' },
        { pattern: /^(اشرح|علمني|explain)/i, response: 'أبشر! 🎓 تبسيط العلوم هو مهارتي. ما هو المصطلح الذي تريد فهمه؟' },
        { pattern: /^(متى|when)/i, response: 'الآن هو أفضل وقت! ⏱️ التكنولوجيا لا تنتظر أحداً.' }
    ];

    function getAIResponse(input) {
        input = input.toLowerCase().trim();

        // 1. Exact/Regex Match
        for (const item of knowledgeBase) {
            if (item.pattern.test(input)) {
                return item.response;
            }
        }

        // 2. Fallback
        const fallbacks = [
            'سؤال ممتاز! 🤔 لكنني أحتاج لسياق أكثر للإجابة بدقة.',
            'هل يمكنك صياغة السؤال بطريقة أخرى؟ 🤖',
            'هذا الموضوع متقدم جداً! هل له علاقة بمشروعك الحالي؟ �',
            'بصفتي ذكاء اصطناعي، ما زلت أتعلم من محادثاتكم. �',
            '404 Answer Not Found! 😅 لكنني أحب فضولك.',
            'هل تبحث عن خدمة معينة لدينا؟'
        ];
        return fallbacks[Math.floor(Math.random() * fallbacks.length)];
    }

    // Suggested Questions (Chips)
    function showSuggestedQuestions() {
        if (document.querySelector('.suggestion-chips')) return; // Prevent duplicates

        const suggestions = [
            'من هو منصور؟',
            'ما هي خدماتكم؟',
            'نكتة مبرمجين 😂',
            'شرح Deep Learning'
        ];

        const chipsContainer = document.createElement('div');
        chipsContainer.className = 'suggestion-chips d-flex gap-2 flex-wrap mt-2 px-3 pb-2';

        suggestions.forEach(text => {
            const chip = document.createElement('span');
            chip.className = 'badge bg-secondary cursor-pointer hover-accent';
            chip.style.cursor = 'pointer';
            chip.textContent = text;
            chip.onclick = () => {
                chatInput.value = text;
                sendMessage();
            };
            chipsContainer.appendChild(chip);
        });

        // Append before input area
        document.querySelector('.chat-input-area').before(chipsContainer);
    }

    // Call suggestions on load
    showSuggestedQuestions();

    // Improved Output with Markdown Support
    function outputMessage(text, sender) {
        const div = document.createElement('div');
        div.classList.add('chat-message', sender);

        // Simple Markdown Parsers
        // Bold: **text** -> <strong>text</strong>
        text = text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
        // Newline: \n -> <br>
        text = text.replace(/\n/g, '<br>');

        div.innerHTML = text; // Use innerHTML to render tags
        chatMessages.appendChild(div);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function showTypingIndicator() {
        const div = document.createElement('div');
        div.id = 'typingIndicator';
        div.classList.add('chat-message', 'bot');
        div.innerHTML = '<span class="spinner-grow spinner-grow-sm" role="status"></span> يكتب...';
        chatMessages.appendChild(div);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function removeTypingIndicator() {
        const indicator = document.getElementById('typingIndicator');
        if (indicator) indicator.remove();
    }
});
