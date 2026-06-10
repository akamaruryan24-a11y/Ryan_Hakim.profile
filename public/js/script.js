document.addEventListener('DOMContentLoaded', () => {

    /* ==========================================================================
       1. SCROLL ANIMATIONS & INTERSECTION OBSERVER
       ========================================================================== */
    const animElements = document.querySelectorAll('.animate-on-scroll');
    const observerOptions = {
        root: null,
        threshold: 0.1,
        rootMargin: "0px 0px -50px 0px"
    };

    const scrollObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('in-view');
                observer.unobserve(entry.target); // Animasi sekali saja
            }
        });
    }, observerOptions);

    animElements.forEach(el => scrollObserver.observe(el));

    // Nav active link based on scroll section
    const sections = document.querySelectorAll('section');
    const navLinks = document.querySelectorAll('.nav-link');
    const navDots = document.querySelectorAll('.nav-dots-desktop .dot');

    const sectionObserverOptions = {
        root: null,
        threshold: 0.5
    };

    const sectionObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const activeId = entry.target.getAttribute('id');
                
                // Update nav links
                navLinks.forEach(link => {
                    if (link.getAttribute('data-section') === activeId) {
                        link.classList.add('active');
                    } else {
                        link.classList.remove('active');
                    }
                });

                // Update dots
                navDots.forEach(dot => {
                    if (dot.getAttribute('data-section') === activeId) {
                        dot.classList.add('active');
                    } else {
                        dot.classList.remove('active');
                    }
                });
            }
        });
    }, sectionObserverOptions);

    sections.forEach(sec => sectionObserver.observe(sec));


    /* ==========================================================================
       2. TYPING EFFECT
       ========================================================================== */
    const typingText = document.getElementById('typing-text');
    if (typingText) {
        const words = ['Ryan Hakim Firmansyah', 'Creative Designer', '3D Artist', 'Photographer'];
        let wordIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        let typeSpeed = 100;

        function type() {
            const currentWord = words[wordIndex];
            
            if (isDeleting) {
                typingText.textContent = currentWord.substring(0, charIndex - 1);
                charIndex--;
                typeSpeed = 50;
            } else {
                typingText.textContent = currentWord.substring(0, charIndex + 1);
                charIndex++;
                typeSpeed = 120;
            }

            if (!isDeleting && charIndex === currentWord.length) {
                // Selesai mengetik satu kata, jeda sebelum menghapus
                typeSpeed = 2000;
                isDeleting = true;
            } else if (isDeleting && charIndex === 0) {
                // Selesai menghapus, pindah ke kata berikutnya
                isDeleting = false;
                wordIndex = (wordIndex + 1) % words.length;
                typeSpeed = 500;
            }

            setTimeout(type, typeSpeed);
        }

        // Jalankan typing effect
        setTimeout(type, 1000);
    }


    /* ==========================================================================
       3. CANVAS PARTICLE SYSTEM
       ========================================================================== */
    const canvas = document.getElementById('particles-canvas');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        let particles = [];
        let animationFrameId;

        // Resize Canvas
        function resizeCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        window.addEventListener('resize', resizeCanvas);
        resizeCanvas();

        // Particle Class
        class Particle {
            constructor() {
                this.x = Math.random() * canvas.width;
                this.y = Math.random() * canvas.height;
                this.size = Math.random() * 2 + 1;
                this.speedX = Math.random() * 0.6 - 0.3;
                this.speedY = Math.random() * 0.6 - 0.3;
                this.color = 'rgba(0, 212, 255, ' + (Math.random() * 0.5 + 0.2) + ')';
            }

            update() {
                this.x += this.speedX;
                this.y += this.speedY;

                // Memantul dari tepi screen
                if (this.x > canvas.width || this.x < 0) this.speedX = -this.speedX;
                if (this.y > canvas.height || this.y < 0) this.speedY = -this.speedY;
            }

            draw() {
                ctx.fillStyle = this.color;
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fill();
            }
        }

        // Initialize Particles
        const particleCount = Math.min(Math.floor(window.innerWidth / 15), 80);
        for (let i = 0; i < particleCount; i++) {
            particles.push(new Particle());
        }

        // Mouse interaction
        let mouse = { x: null, y: null, radius: 150 };
        window.addEventListener('mousemove', (e) => {
            mouse.x = e.x;
            mouse.y = e.y;
        });

        window.addEventListener('mouseout', () => {
            mouse.x = null;
            mouse.y = null;
        });

        // Draw Lines
        function connectParticles() {
            for (let a = 0; a < particles.length; a++) {
                for (let b = a + 1; b < particles.length; b++) {
                    const dist = Math.hypot(particles[a].x - particles[b].x, particles[a].y - particles[b].y);
                    if (dist < 100) {
                        const opacity = 1 - (dist / 100);
                        ctx.strokeStyle = `rgba(124, 58, 237, ${opacity * 0.15})`; // Violet line
                        ctx.lineWidth = 0.5;
                        ctx.beginPath();
                        ctx.moveTo(particles[a].x, particles[a].y);
                        ctx.lineTo(particles[b].x, particles[b].y);
                        ctx.stroke();
                    }
                }

                // Connect to mouse
                if (mouse.x !== null) {
                    const mouseDist = Math.hypot(particles[a].x - mouse.x, particles[a].y - mouse.y);
                    if (mouseDist < mouse.radius) {
                        const opacity = 1 - (mouseDist / mouse.radius);
                        ctx.strokeStyle = `rgba(0, 212, 255, ${opacity * 0.25})`; // Electric Blue to mouse
                        ctx.lineWidth = 0.8;
                        ctx.beginPath();
                        ctx.moveTo(particles[a].x, particles[a].y);
                        ctx.lineTo(mouse.x, mouse.y);
                        ctx.stroke();
                    }
                }
            }
        }

        // Animation Loop
        function animateParticles() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            particles.forEach(p => {
                p.update();
                p.draw();
            });
            connectParticles();
            animationFrameId = requestAnimationFrame(animateParticles);
        }

        animateParticles();
    }


    /* ==========================================================================
       4. PORTFOLIO FILTER
       ========================================================================== */
    const filterBtns = document.querySelectorAll('.filter-btn');
    const portfolioCards = document.querySelectorAll('.portfolio-card');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Remove active from all btns
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const filterValue = btn.getAttribute('data-filter');

            portfolioCards.forEach(card => {
                if (filterValue === 'all') {
                    card.style.display = 'block';
                    setTimeout(() => card.style.opacity = '1', 50);
                } else {
                    const cardCategory = card.getAttribute('data-category');
                    if (cardCategory === filterValue) {
                        card.style.display = 'block';
                        setTimeout(() => card.style.opacity = '1', 50);
                    } else {
                        card.style.opacity = '0';
                        setTimeout(() => card.style.display = 'none', 300);
                    }
                }
            });
        });
    });


    /* ==========================================================================
       5. PORTFOLIO LIGHTBOX
       ========================================================================== */
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxCaption = document.getElementById('lightbox-caption');
    const lightboxClose = document.getElementById('lightbox-close');
    const viewButtons = document.querySelectorAll('.portfolio-view-btn');

    if (lightbox && lightboxImg && lightboxClose) {
        viewButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const imgSrc = btn.getAttribute('data-src');
                const imgTitle = btn.getAttribute('data-title');

                lightboxImg.src = imgSrc;
                lightboxCaption.textContent = imgTitle;
                lightbox.classList.add('active');
                document.body.style.overflow = 'hidden'; // Disable page scroll
            });
        });

        const closeLightbox = () => {
            lightbox.classList.remove('active');
            document.body.style.overflow = '';
        };

        lightboxClose.addEventListener('click', closeLightbox);
        
        // Close on clicking backdrop
        lightbox.querySelector('.lightbox-backdrop').addEventListener('click', closeLightbox);

        // Close on Esc key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && lightbox.classList.contains('active')) {
                closeLightbox();
            }
        });
    }


    /* ==========================================================================
       6. AI CHATBOT WIDGET
       ========================================================================== */
    const chatbotWidget = document.getElementById('chatbot-widget');
    const chatbotToggle = document.getElementById('chatbot-toggle');
    const chatbotWindow = document.getElementById('chatbot-window');
    const chatbotMinimize = document.getElementById('chatbot-minimize');
    const chatbotForm = document.getElementById('chatbot-form');
    const chatbotInput = document.getElementById('chatbot-input');
    const chatbotMessages = document.getElementById('chatbot-messages');
    const chatbotBadge = document.querySelector('.chatbot-badge');

    if (chatbotToggle && chatbotWindow) {
        // Toggle Chat Window
        chatbotToggle.addEventListener('click', () => {
            chatbotWidget.classList.toggle('active');
            
            // Hide badge when opened
            if (chatbotWidget.classList.contains('active') && chatbotBadge) {
                chatbotBadge.style.display = 'none';
            }
        });

        // Minimize Chat Window
        chatbotMinimize.addEventListener('click', () => {
            chatbotWidget.classList.remove('active');
        });

        // Form Submit / Send Message
        chatbotForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const messageText = chatbotInput.value.trim();
            if (!messageText) return;

            // Append User Message
            appendMessage(messageText, 'user');
            chatbotInput.value = '';

            // Show Typing Indicator
            const typingIndicator = appendTypingIndicator();
            scrollToBottom();

            // Fetch from backend API
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch('/chatbot', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ message: messageText })
            })
            .then(res => {
                if (!res.ok) throw new Error('Network response error');
                return res.json();
            })
            .then(data => {
                // Remove Typing Indicator
                typingIndicator.remove();
                
                // Append Bot Message
                appendMessage(data.reply, 'bot');
                scrollToBottom();
            })
            .catch(error => {
                console.error('Error chatbot request:', error);
                typingIndicator.remove();
                appendMessage('Maaf, saya sedang mengalami kesulitan koneksi. Coba lagi nanti ya! 🙏', 'bot');
                scrollToBottom();
            });
        });

        // Suggestion Chips Click
        const suggestionChips = document.querySelectorAll('.suggestion-chip');
        suggestionChips.forEach(chip => {
            chip.addEventListener('click', () => {
                const text = chip.getAttribute('data-msg');
                chatbotInput.value = text;
                chatbotForm.dispatchEvent(new Event('submit'));
            });
        });

        // Helper: Append Message
        function appendMessage(text, sender) {
            const messageDiv = document.createElement('div');
            messageDiv.className = `chat-message ${sender}`;

            const bubbleDiv = document.createElement('div');
            bubbleDiv.className = 'message-bubble';
            bubbleDiv.innerHTML = text; // allow bold/formatting from server

            if (sender === 'bot') {
                const avatarDiv = document.createElement('div');
                avatarDiv.className = 'message-avatar';
                avatarDiv.innerHTML = `
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 8V4H8"/><rect x="2" y="2" width="20" height="8" rx="2"/><path d="M2 14h20"/><rect x="2" y="14" width="20" height="8" rx="2"/>
                    </svg>
                `;
                messageDiv.appendChild(avatarDiv);
            }

            messageDiv.appendChild(bubbleDiv);
            chatbotMessages.appendChild(messageDiv);
        }

        // Helper: Append Typing Indicator
        function appendTypingIndicator() {
            const indicatorDiv = document.createElement('div');
            indicatorDiv.className = 'chat-message bot typing';
            
            const avatarDiv = document.createElement('div');
            avatarDiv.className = 'message-avatar';
            avatarDiv.innerHTML = `
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 8V4H8"/><rect x="2" y="2" width="20" height="8" rx="2"/><path d="M2 14h20"/><rect x="2" y="14" width="20" height="8" rx="2"/>
                </svg>
            `;

            const bubbleDiv = document.createElement('div');
            bubbleDiv.className = 'message-bubble typing-dots';
            bubbleDiv.innerHTML = `
                <span class="dot"></span>
                <span class="dot"></span>
                <span class="dot"></span>
            `;

            indicatorDiv.appendChild(avatarDiv);
            indicatorDiv.appendChild(bubbleDiv);
            chatbotMessages.appendChild(indicatorDiv);
            return indicatorDiv;
        }

        // Helper: Scroll to bottom of chat
        function scrollToBottom() {
            chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
        }
    }
});