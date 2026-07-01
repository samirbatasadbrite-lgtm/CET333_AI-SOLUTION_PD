/* assets/js/script.js */
/* Interactive UI behavior for AI-Solutions website */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Highlight Active Nav Links
    const currentPath = window.location.pathname;
    const pageName = currentPath.substring(currentPath.lastIndexOf('/') + 1);
    const navLinks = document.querySelectorAll('.navbar-nav .nav-link');

    navLinks.forEach(link => {
        const linkPath = link.getAttribute('href');
        if (linkPath === pageName || (pageName === '' && linkPath === 'index.php') || (pageName === 'index.php' && linkPath === 'index.php')) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });

    // 2. Chatbot Widget Functionality
    const chatBubble = document.getElementById('chatBubble');
    const chatPanel = document.getElementById('chatPanel');
    const chatClose = document.getElementById('chatClose');
    const chatForm = document.getElementById('chatForm');
    const chatInput = document.getElementById('chatInput');
    const chatBody = document.getElementById('chatBody');

    if (chatBubble && chatPanel && chatClose) {
        // Toggle Chat Panel
        chatBubble.addEventListener('click', () => {
            chatPanel.classList.add('active');
            chatInput.focus();
            // Remove notification dot if present
            const badge = chatBubble.querySelector('.badge-dot');
            if (badge) badge.remove();
        });

        chatClose.addEventListener('click', () => {
            chatPanel.classList.remove('active');
        });

        // Submit message via input
        chatForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const messageText = chatInput.value.trim();
            if (messageText === '') return;

            // Render user message
            appendChatMessage(messageText, 'user');
            chatInput.value = '';

            // Simulate bot processing and reply
            setTimeout(() => {
                const response = getBotResponse(messageText);
                appendChatMessage(response, 'bot');
                chatBody.scrollTop = chatBody.scrollHeight;
            }, 600);
        });
    }

    // Append Message to Chat Panel
    function appendChatMessage(content, sender) {
        const msgDiv = document.createElement('div');
        msgDiv.className = `chat-message ${sender}`;
        msgDiv.innerHTML = content;
        chatBody.appendChild(msgDiv);
        chatBody.scrollTop = chatBody.scrollHeight;
    }

    // Bot Response Logic (Keyword Matching + Inline Actions)
    function getBotResponse(userMsg) {
        const msg = userMsg.toLowerCase();

        // Check greetings
        if (msg.includes('hello') || msg.includes('hi') || msg.includes('hey') || msg.includes('greeting')) {
            return `Hello! Welcome to AI-Solutions. I am your local AI Assistant. How can I help you today?<br><br>
                    You can ask about:<br>
                    • <strong>Solutions</strong> we offer<br>
                    • Our <strong>location</strong> or <strong>contact</strong> details<br>
                    • How to <strong>submit an enquiry</strong>`;
        }

        // Contact info
        if (msg.includes('contact') || msg.includes('phone') || msg.includes('call') || msg.includes('telephone') || msg.includes('email') || msg.includes('support')) {
            return `You can reach our team directly using the following options:<br>
                    📞 <strong>Phone:</strong> +44 7700 900077<br>
                    ✉️ <strong>Email:</strong> <a href="mailto:info@ai-solutions.com">info@ai-solutions.com</a><br><br>
                    Or submit an enquiry right here in the chat! Click the button below to load the enquiry form:<br>
                    <button class="btn btn-sm btn-primary-custom mt-2 w-100" onclick="showChatEnquiryForm()">Submit Enquiry</button>`;
        }

        // Location info
        if (msg.includes('location') || msg.includes('address') || msg.includes('where') || msg.includes('office') || msg.includes('sunderland')) {
            return `Our head office is located in Sunderland, North East England:<br>
                    📍 <strong>AI-Solutions Ltd</strong><br>
                    Sunderland Software Centre<br>
                    Tavistock Place<br>
                    Sunderland, SR1 3PL<br><br>
                    We welcome scheduled visitors Monday through Friday, 9:00 AM – 5:00 PM.`;
        }

        // Solutions info
        if (msg.includes('solution') || msg.includes('service') || msg.includes('product') || msg.includes('what do you do') || msg.includes('capability')) {
            return `We specialize in deploying tailored enterprise AI services:<br>
                    1. 🤖 <strong>Custom AI Chatbots</strong><br>
                    2. 📈 <strong>Predictive Analytics</strong><br>
                    3. ⚙️ <strong>Workflow Automation</strong><br>
                    4. 👁️ <strong>Computer Vision</strong><br>
                    5. 💬 <strong>Natural Language Processing</strong><br>
                    6. 🖥️ <strong>Enterprise AI Infrastructure</strong><br><br>
                    Learn more details on our <a href="solutions.php">Solutions Page</a>!`;
        }

        // Pricing info
        if (msg.includes('price') || msg.includes('cost') || msg.includes('pricing') || msg.includes('rate') || msg.includes('quote')) {
            return `All our software and model deployment solutions are bespoke, tailored to match your precise enterprise requirements.<br><br>
                    Please trigger an enquiry, and one of our consultants will analyze your needs and provide a full estimate:<br>
                    <button class="btn btn-sm btn-primary-custom mt-2 w-100" onclick="showChatEnquiryForm()">Request a Custom Quote</button>`;
        }

        // Enquiry trigger
        if (msg.includes('enquiry') || msg.includes('enquire') || msg.includes('submit') || msg.includes('form') || msg.includes('message') || msg.includes('staff') || msg.includes('human')) {
            return `Certainly! Let's get your details so our team can follow up.<br>
                    Please fill out the form directly below inside this chat widget:
                    <div id="chatFormPlaceholder"></div>`;
        }

        // Fallback (Transfer to staff recommendation)
        return `I'm a local AI assistant and might not have the answer to that specific question.<br><br>
                Let me transfer you to our staff! Please click the button below to submit your details and request a callback:<br>
                <button class="btn btn-sm btn-primary-custom mt-2 w-100" onclick="showChatEnquiryForm()">Transfer to Staff (Submit Enquiry)</button>`;
    }

    // Expose showChatEnquiryForm globally so inline buttons can invoke it
    window.showChatEnquiryForm = () => {
        // Find or create chat form container inside chat body
        let container = document.getElementById('chatFormPlaceholder');
        if (!container) {
            // Append a new block message with form placeholder
            appendChatMessage(`Please fill out the details below to submit your enquiry to our staff:`, 'bot');
            const targetDiv = document.createElement('div');
            targetDiv.id = 'chatFormPlaceholder';
            chatBody.appendChild(targetDiv);
            chatBody.scrollTop = chatBody.scrollHeight;
            container = targetDiv;
        }

        container.innerHTML = `
            <div class="chat-form-container">
                <form id="inlineChatEnquiryForm" onsubmit="handleInlineEnquirySubmit(event)">
                    <div class="mb-2">
                        <label class="form-label mb-0 fw-semibold">Full Name *</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. John Doe" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label mb-0 fw-semibold">Email *</label>
                        <input type="email" name="email" class="form-control" placeholder="e.g. john@example.com" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label mb-0 fw-semibold">Phone</label>
                        <input type="text" name="phone" class="form-control" placeholder="Optional">
                    </div>
                    <div class="mb-2">
                        <label class="form-label mb-0 fw-semibold">Company</label>
                        <input type="text" name="company" class="form-control" placeholder="Optional">
                    </div>
                    <div class="mb-2">
                        <label class="form-label mb-0 fw-semibold">Job Scope / Details *</label>
                        <textarea name="job_details" class="form-control" rows="2" placeholder="Describe what you need..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary-custom btn-sm w-100 mt-2">Submit Enquiry</button>
                </form>
                <div id="inlineFormFeedback" class="mt-2 text-center" style="display: none;"></div>
            </div>
        `;
        chatBody.scrollTop = chatBody.scrollHeight;
    };

    // AJAX Form submission inside chatbot widget
    window.handleInlineEnquirySubmit = (e) => {
        e.preventDefault();
        const form = e.target;
        const feedback = document.getElementById('inlineFormFeedback');
        const submitBtn = form.querySelector('button[type="submit"]');

        submitBtn.disabled = true;
        submitBtn.innerText = 'Submitting...';

        // Gather form data
        const formData = new FormData(form);
        formData.append('ajax_submit', '1');

        fetch('contact.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                feedback.style.display = 'block';
                feedback.className = 'mt-2 text-success fw-bold';
                feedback.innerText = 'Enquiry submitted successfully!';
                form.reset();
                setTimeout(() => {
                    form.style.display = 'none';
                    appendChatMessage(`Thank you! Your enquiry has been logged as Ticket #${data.enquiry_id}. Our team will contact you within 24 hours.`, 'bot');
                }, 1500);
            } else {
                feedback.style.display = 'block';
                feedback.className = 'mt-2 text-danger fw-bold';
                feedback.innerText = data.errors ? data.errors.join(' ') : 'Validation failed. Please verify fields.';
                submitBtn.disabled = false;
                submitBtn.innerText = 'Submit Enquiry';
            }
        })
        .catch(err => {
            feedback.style.display = 'block';
            feedback.className = 'mt-2 text-danger fw-bold';
            feedback.innerText = 'An unexpected connection error occurred.';
            submitBtn.disabled = false;
            submitBtn.innerText = 'Submit Enquiry';
        });
    };

    // 3. Client-Side Form Validations (Public Enquiry Form)
    const publicContactForm = document.getElementById('publicEnquiryForm');
    if (publicContactForm) {
        publicContactForm.addEventListener('submit', (e) => {
            const name = publicContactForm.querySelector('[name="name"]').value.trim();
            const email = publicContactForm.querySelector('[name="email"]').value.trim();
            const jobDetails = publicContactForm.querySelector('[name="job_details"]').value.trim();
            let errors = [];

            if (name.length < 2) {
                errors.push("Full Name must be at least 2 characters.");
            }
            
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                errors.push("Please provide a valid email address.");
            }

            if (jobDetails.length < 10) {
                errors.push("Project Scope / Job Details must be at least 10 characters long.");
            }

            if (errors.length > 0) {
                e.preventDefault();
                alert(errors.join("\n"));
            }
        });
    }

    // 4. Admin Panel Collapsible Enquiries Toggle
    const enquirySummaries = document.querySelectorAll('.enquiry-summary');
    enquirySummaries.forEach(summary => {
        summary.addEventListener('click', () => {
            const details = summary.nextElementSibling;
            summary.classList.toggle('active');
            details.classList.toggle('active');
        });
    });
});
