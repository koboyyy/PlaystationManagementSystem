document.addEventListener("DOMContentLoaded", function () {
    // Find all password inputs on the page
    const passwordInputs = document.querySelectorAll('input[type="password"]');

    passwordInputs.forEach(function (input) {
        // Prevent double wrapping
        if (input.dataset.passwordToggleBound === "true") return;
        input.dataset.passwordToggleBound = "true";

        // Create the relative wrapper container
        const wrapper = document.createElement('div');
        wrapper.className = 'password-toggle-wrapper';
        wrapper.style.position = 'relative';
        wrapper.style.display = 'block';
        wrapper.style.width = '100%';

        // Copy spacing and layout classes from input to wrapper
        const classesToMove = [];
        input.classList.forEach(function (cls) {
            // Match tailwind margin classes (mt-*, mb-*, my-*, etc.)
            if (/^m[tbrlxy]?-\d+$/.test(cls)) {
                wrapper.classList.add(cls);
                classesToMove.push(cls);
            }
        });
        
        // Remove moved margin classes from input to keep layout clean
        classesToMove.forEach(cls => input.classList.remove(cls));

        // Copy block or w-full helper classes to wrapper if present
        if (input.classList.contains('block')) {
            wrapper.classList.add('block');
        }
        if (input.classList.contains('w-full')) {
            wrapper.classList.add('w-full');
        }

        // Insert wrapper in DOM before the input
        input.parentNode.insertBefore(wrapper, input);
        // Move input inside the wrapper
        wrapper.appendChild(input);

        // Set padding-right on input so text doesn't overlap the eye icon
        input.style.setProperty('padding-right', '45px', 'important');

        // Create toggle span element (avoids neubrutalism button styling overrides)
        const toggleBtn = document.createElement('span');
        toggleBtn.role = 'button';
        toggleBtn.tabIndex = 0;
        toggleBtn.className = 'password-toggle-icon';
        
        // Inline styles for absolute positioning and layout
        toggleBtn.style.position = 'absolute';
        toggleBtn.style.right = '14px';
        toggleBtn.style.top = '50%';
        toggleBtn.style.transform = 'translateY(-50%)';
        toggleBtn.style.cursor = 'pointer';
        toggleBtn.style.display = 'flex';
        toggleBtn.style.alignItems = 'center';
        toggleBtn.style.justifyContent = 'center';
        toggleBtn.style.zIndex = '10';
        toggleBtn.style.color = '#718096'; // neutral gray
        toggleBtn.style.transition = 'color 0.15s ease-in-out, transform 0.15s ease-in-out';
        toggleBtn.style.userSelect = 'none';

        // SVGs for eye states
        const eyeOpenSvg = `
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                <circle cx="12" cy="12" r="3"></circle>
            </svg>
        `;

        const eyeCloseSvg = `
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                <line x1="1" y1="1" x2="23" y2="23"></line>
            </svg>
        `;

        // Initialize with hidden state (eye closed icon)
        toggleBtn.innerHTML = eyeCloseSvg;
        wrapper.appendChild(toggleBtn);

        // Hover animations
        toggleBtn.addEventListener('mouseenter', function () {
            toggleBtn.style.color = '#6366F1'; // Neubrutalism Indigo Accent
            toggleBtn.style.transform = 'translateY(-50%) scale(1.1)';
        });

        toggleBtn.addEventListener('mouseleave', function () {
            toggleBtn.style.color = '#718096';
            toggleBtn.style.transform = 'translateY(-50%) scale(1)';
        });

        // Click action to toggle input type and SVG icon
        function toggleVisibility() {
            if (input.type === 'password') {
                input.type = 'text';
                toggleBtn.innerHTML = eyeOpenSvg;
            } else {
                input.type = 'password';
                toggleBtn.innerHTML = eyeCloseSvg;
            }
            // Put focus back to input so user can continue typing
            input.focus();
        }

        toggleBtn.addEventListener('click', toggleVisibility);
        
        // Accessibility: Allow toggling with Enter or Space key
        toggleBtn.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                toggleVisibility();
            }
        });
    });
});
