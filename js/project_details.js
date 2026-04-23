/* ============================================
   PROJECT DETAIL PAGE JS
   ============================================ */

document.addEventListener('DOMContentLoaded', () => {

    // ---- Elements ----
    const yearSpan = document.getElementById('year');
    const demoBtn = document.getElementById('demo-btn');
    const demoModal = document.getElementById('demo-modal');
    const modalClose = document.getElementById('modal-close');
    const suggestionForm = document.getElementById('suggestion-form');
    const revealElements = document.querySelectorAll('.reveal');

    // ---- Set year ----
    if (yearSpan) yearSpan.textContent = new Date().getFullYear();

    // ---- Demo Modal ----
    function openModal() {
        demoModal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        demoModal.classList.remove('active');
        document.body.style.overflow = '';
    }

    if (demoBtn) demoBtn.addEventListener('click', (e) => {
        e.preventDefault();
        openModal();
    });

    if (modalClose) modalClose.addEventListener('click', closeModal);

    if (demoModal) demoModal.addEventListener('click', (e) => {
        if (e.target === demoModal) closeModal();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeModal();
    });

    // ---- Scroll Reveal ----
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -40px 0px'
    });

    revealElements.forEach(el => revealObserver.observe(el));

    // ---- Suggestion Form ----
    if (suggestionForm) {
        suggestionForm.addEventListener('submit', (e) => {
            e.preventDefault();

            const btn = suggestionForm.querySelector('button[type="submit"]');
            const originalHTML = btn.innerHTML;

            // Success state
            btn.innerHTML = 'Feedback Submitted! <i class="fas fa-check"></i>';
            btn.style.backgroundColor = '#22c55e';
            btn.style.borderColor = '#22c55e';
            btn.disabled = true;
            suggestionForm.reset();

            // Reset after 3 seconds
            setTimeout(() => {
                btn.innerHTML = originalHTML;
                btn.style.backgroundColor = '';
                btn.style.borderColor = '';
                btn.disabled = false;
            }, 3000);
        });
    }

});