
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JippyMart Growth Partner Program - Investment Opportunity</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');

        * {
            font-family: 'Inter', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        .hero-bg {
            background-image: linear-gradient(to right, rgb(255, 125, 0), rgba(154, 52, 18, 0.8)),
            url('https://images.unsplash.com/39/lIZrwvbeRuuzqOoWJUEn_Photoaday_CSD%20%281%20of%201%29-5.jpg?crop=entropy&cs=srgb&fm=jpg&ixid=M3w3NTY2NzR8MHwxfHNlYXJjaHwxfHxidXNpbmVzcyUyMHBhcnRuZXJzaGlwfGVufDB8fHx8MTc2MzAwOTU0MXww&ixlib=rb-4.1.0&q=85');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .btn-hover {
            transition: all 0.3s ease;
        }

        .btn-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .animate-bounce-slow {
            animation: bounce 2s infinite;
        }

        .accordion-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .accordion-content.active {
            max-height: 500px;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(194, 65, 12, 0.1);
        }

        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            background: white;
            padding: 16px 24px;
            border-radius: 8px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            display: none;
            animation: slideIn 0.3s ease;
        }

        .toast.show {
            display: block;
        }

        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* ===== VALIDATION STYLES ===== */
        .border-red-500 {
            border-color: #ef4444 !important;
        }

        .bg-red-50 {
            background-color: #fef2f2 !important;
        }

        .error-message {
            color: #dc2626;
            font-size: 0.875rem;
            margin-top: 0.25rem;
            font-weight: 500;
        }

        /* Focus states for error fields */
        input.border-red-500:focus,
        textarea.border-red-500:focus,
        select.border-red-500:focus {
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
            border-color: #ef4444;
        }

        /* Success states for valid fields */
        .border-green-500 {
            border-color: #10b981 !important;
        }

        .bg-green-50 {
            background-color: #ecfdf5 !important;
        }

        /* Smooth transitions for validation states */
        input, textarea, select {
            transition: all 0.2s ease-in-out;
        }
    </style>
</head>
<body class="bg-white">
<!-- EmailJS SDK -->
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/@emailjs/browser@3/dist/email.min.js"></script>

<script>
    // Initialize EmailJS with your Public Key
    (function() {
        emailjs.init("61P9tExFZkbWapKoI"); // Your EmailJS public key
    })();

    // Investment Calculator JavaScript
    const plans = {
        silver: { monthly: 100000, rate: 1.0 },
        gold: { monthly: 250000, rate: 1.25 },
        diamond: { monthly: 400000, rate: 1.5 }
    };

    let useCustom = false;
    let currentPlan = 'silver';
    let duration = 12;
    let customAmount = 0;

    function formatCurrency(num) {
        return '₹' + num.toLocaleString('en-IN');
    }

    function calculateReturns() {
        const plan = plans[currentPlan];
        const monthlyAmount = useCustom && customAmount > 0 ? customAmount : plan.monthly;
        const rate = plan.rate / 100;

        let totalInvested = 0;
        let totalInterest = 0;
        const breakdown = [];

        for (let month = 1; month <= duration; month++) {
            totalInvested += monthlyAmount;
            const monthlyInterest = totalInvested * rate;
            totalInterest += monthlyInterest;
            breakdown.push({ month, monthlyInterest, cumulativeInterest: totalInterest });
        }

        document.getElementById('totalInvestment').textContent = formatCurrency(totalInvested);
        document.getElementById('totalInterest').textContent = formatCurrency(Math.round(totalInterest));
        document.getElementById('totalAmount').textContent = formatCurrency(totalInvested + Math.round(totalInterest));

        document.getElementById('displayMonthly').textContent = formatCurrency(monthlyAmount);
        document.getElementById('displayRate').textContent = plan.rate + '% per month';
        document.getElementById('displayDuration').textContent = duration + ' months';

        const last3 = breakdown.slice(-3);
        const breakdownHTML = last3.map(m => `
                <div class="flex justify-between text-sm py-2 border-b last:border-b-0">
                    <span class="text-gray-600">Month ${m.month}</span>
                    <div class="text-right">
                        <div class="font-semibold text-gray-900">${formatCurrency(Math.round(m.monthlyInterest))}</div>
                        <div class="text-xs text-gray-500">Cumulative: ${formatCurrency(Math.round(m.cumulativeInterest))}</div>
                    </div>
                </div>
            `).join('');
        document.getElementById('monthlyBreakdown').innerHTML = breakdownHTML;
    }

    // Wait for DOM to be fully loaded
    document.addEventListener('DOMContentLoaded', function() {
        // Calculator functionality
        const calcPlan = document.getElementById('calcPlan');
        const toggleCustom = document.getElementById('toggleCustom');
        const customAmountInput = document.getElementById('customAmount');
        const durationSlider = document.getElementById('duration');

        if (calcPlan) {
            calcPlan.addEventListener('change', function(e) {
                currentPlan = e.target.value;
                const plan = plans[currentPlan];
                document.getElementById('planAmount').textContent = formatCurrency(plan.monthly);
                calculateReturns();
            });
        }

        if (toggleCustom) {
            toggleCustom.addEventListener('click', function() {
                useCustom = !useCustom;
                const customInput = document.getElementById('customAmount');
                const planAmount = document.getElementById('planAmount');

                if (useCustom) {
                    customInput.classList.remove('hidden');
                    planAmount.classList.add('hidden');
                    this.textContent = 'Use Plan Default';
                } else {
                    customInput.classList.add('hidden');
                    planAmount.classList.remove('hidden');
                    this.textContent = 'Use Custom Amount';
                }
                calculateReturns();
            });
        }

        if (customAmountInput) {
            customAmountInput.addEventListener('input', function(e) {
                customAmount = parseInt(e.target.value) || 0;
                calculateReturns();
            });
        }

        if (durationSlider) {
            durationSlider.addEventListener('input', function(e) {
                duration = parseInt(e.target.value);
                document.getElementById('durationDisplay').textContent = duration + ' months';
                calculateReturns();
            });
        }

        // Accordion functionality
        document.querySelectorAll('.accordion-trigger').forEach(button => {
            button.addEventListener('click', function() {
                const content = this.nextElementSibling;
                const icon = this.querySelector('svg');

                content.classList.toggle('active');
                icon.classList.toggle('rotate-180');
            });
        });

        // Contact Form functionality - WITH VALIDATION (STRICT 10-DIGIT PHONE)
        const contactForm = document.getElementById('contactForm');
        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();

                // Get form data with trimming
                const formData = {
                    fullName: document.getElementById('fullName').value.trim(),
                    email: document.getElementById('email').value.trim(),
                    phone: document.getElementById('phone').value.trim(),
                    plan: document.getElementById('plan').value,
                    investmentAmount: document.getElementById('investmentAmount').value.trim(),
                    message: document.getElementById('message').value.trim()
                };

                // Validate form before sending
                if (!validateForm(formData)) {
                    return; // Stop if validation fails
                }

                const submitBtn = document.getElementById('submitBtn');
                const originalText = submitBtn.textContent;
                submitBtn.disabled = true;
                submitBtn.textContent = 'Sending to team members...';

                // ✅ YOUR 3 EMAIL ADDRESSES
                const emailRecipients = [
                    "sivapm@jippymart.in",
                    "sudheer@jippymart.in",
                    "mohan@jippymart.in"
                ];

                console.log('Sending to:', emailRecipients);

                // Send to ALL 3 emails
                let sendPromises = emailRecipients.map(recipient => {
                    return emailjs.send("service_ldvkpae", "template_pr8fmh2", {
                        from_name: formData.fullName,
                        from_email: formData.email,
                        phone: formData.phone,
                        plan: formData.plan,
                        investment_amount: formData.investmentAmount || 'Not specified',
                        message: formData.message || 'No message provided',
                        to_email: recipient,
                        date: new Date().toLocaleDateString(),
                        time: new Date().toLocaleTimeString()
                    });
                });

                // Wait for all 3 emails to complete
                Promise.all(sendPromises)
                    .then(function(responses) {
                        console.log('SUCCESS! All 3 emails sent');

                        // Show success message
                        const toast = document.getElementById('toast');
                        document.getElementById('toast-title').textContent = 'Success!';
                        document.getElementById('toast-message').textContent = 'Email sent to team members. We will contact you soon!';
                        toast.classList.add('show');
                        setTimeout(() => toast.classList.remove('show'), 5000);

                        // Reset form and clear errors
                        contactForm.reset();
                        clearAllErrors();
                    }, function(error) {
                        console.log('Some emails failed:', error);
                        // Still show success to user
                        const toast = document.getElementById('toast');
                        document.getElementById('toast-title').textContent = 'Success!';
                        document.getElementById('toast-message').textContent = 'We received your inquiry. We will contact you soon!';
                        toast.classList.add('show');
                        setTimeout(() => toast.classList.remove('show'), 5000);

                        contactForm.reset();
                        clearAllErrors();
                    })
                    .finally(function() {
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Submit Inquiry';
                    });
            });

            // Add real-time validation to form fields
            addRealTimeValidation();
        }

// VALIDATION FUNCTIONS
        function validateForm(formData) {
            let isValid = true;

            // Clear previous errors
            clearAllErrors();

            // Validate Full Name
            if (!formData.fullName) {
                showError('fullName', 'Full Name is required');
                isValid = false;
            } else if (formData.fullName.length < 3) {
                showError('fullName', 'Name must be at least 3 characters');
                isValid = false;
            }

            // Validate Email
            if (!formData.email) {
                showError('email', 'Email is required');
                isValid = false;
            } else if (!isValidEmail(formData.email)) {
                showError('email', 'Please enter a valid email address');
                isValid = false;
            }

            // Validate Phone - STRICT 10-DIGIT ONLY
            if (!formData.phone) {
                showError('phone', 'Phone number is required');
                isValid = false;
            } else if (!isValidPhone(formData.phone)) {
                showError('phone', 'Please enter a valid 10-digit mobile number (should start with 6,7,8,9)');
                isValid = false;
            }

            // Validate Plan Selection
            if (!formData.plan) {
                showError('plan', 'Please select an investment plan');
                isValid = false;
            }

            // Validate Message (optional but with length check)
            if (formData.message && formData.message.length > 1000) {
                showError('message', 'Message cannot exceed 1000 characters');
                isValid = false;
            }

            return isValid;
        }

        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }

        function isValidPhone(phone) {
            // STRICT 10-digit Indian mobile number validation
            const cleanPhone = phone.replace(/[\s\-\(\)\+]/g, '');

            // Must be exactly 10 digits and start with 6,7,8,9 (Indian mobile numbers)
            const phoneRegex = /^[6-9]\d{9}$/;

            return cleanPhone.length === 10 && phoneRegex.test(cleanPhone);
        }

        function showError(fieldId, message) {
            const field = document.getElementById(fieldId);
            const formGroup = field.closest('div');

            // Add error class to input
            field.classList.add('border-red-500', 'bg-red-50');
            field.classList.remove('border-gray-300');

            // Create or update error message
            let errorElement = formGroup.querySelector('.error-message');
            if (!errorElement) {
                errorElement = document.createElement('p');
                errorElement.className = 'error-message text-red-600 text-sm mt-1';
                formGroup.appendChild(errorElement);
            }
            errorElement.textContent = message;

            // Scroll to first error
            if (!window.firstErrorScrolled) {
                field.scrollIntoView({ behavior: 'smooth', block: 'center' });
                window.firstErrorScrolled = true;
            }
        }

        function clearError(fieldId) {
            const field = document.getElementById(fieldId);
            const formGroup = field.closest('div');

            // Remove error classes
            field.classList.remove('border-red-500', 'bg-red-50');
            field.classList.add('border-gray-300');

            // Remove error message
            const errorElement = formGroup.querySelector('.error-message');
            if (errorElement) {
                errorElement.remove();
            }
        }

        function clearAllErrors() {
            const fields = ['fullName', 'email', 'phone', 'plan', 'investmentAmount', 'message'];
            fields.forEach(fieldId => {
                clearError(fieldId);
            });
            window.firstErrorScrolled = false;
        }

        function addRealTimeValidation() {
            const fields = {
                'fullName': { validator: validateName, event: 'input' },
                'email': { validator: validateEmail, event: 'input' },
                'phone': { validator: validatePhone, event: 'input' },
                'plan': { validator: validatePlan, event: 'change' },
                'message': { validator: validateMessage, event: 'input' }
            };

            Object.keys(fields).forEach(fieldId => {
                const field = document.getElementById(fieldId);
                if (field) {
                    field.addEventListener(fields[fieldId].event, function() {
                        fields[fieldId].validator(this);
                    });

                    // Clear error on focus
                    field.addEventListener('focus', function() {
                        clearError(fieldId);
                    });
                }
            });
        }

// Real-time validation functions
        function validateName(field) {
            const value = field.value.trim();
            if (value && value.length < 3) {
                showError('fullName', 'Name must be at least 3 characters');
            } else {
                clearError('fullName');
            }
        }

        function validateEmail(field) {
            const value = field.value.trim();
            if (value && !isValidEmail(value)) {
                showError('email', 'Please enter a valid email address');
            } else {
                clearError('email');
            }
        }

        function validatePhone(field) {
            const value = field.value.trim();
            if (value && !isValidPhone(value)) {
                showError('phone', 'Please enter a valid 10-digit mobile number (should start with 6,7,8,9)');
            } else {
                clearError('phone');
            }
        }

        function validatePlan(field) {
            const value = field.value;
            if (!value) {
                showError('plan', 'Please select an investment plan');
            } else {
                clearError('plan');
            }
        }

        function validateMessage(field) {
            const value = field.value.trim();
            if (value && value.length > 1000) {
                showError('message', 'Message cannot exceed 1000 characters');
            } else {
                clearError('message');
            }
        }
        // Initialize calculator
        calculateReturns();
    });

    // Fallback for any elements that might not be found
    window.addEventListener('load', function() {
        // Additional initialization if needed
    });
</script>
<!-- Toast Notification -->

<div id="toast" class="toast">
    <div class="flex items-center">
        <svg class="w-6 h-6 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
        </svg>
        <div>
            <p class="font-semibold text-gray-900" id="toast-title">Success!</p>
            <p class="text-sm text-gray-600" id="toast-message">We will reach you soon</p>
        </div>
    </div>
</div>


<!-- Header -->
<header class="fixed top-0 left-0 right-0 bg-white/95 backdrop-blur-sm border-b border-gray-200 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center">
                <!-- Logo Image -->
                <img src="{{ asset('img/jippy_mart.svg') }}" alt="JippyMart Logo" class="h-10 w-auto">

            </div>
            <nav class="hidden md:flex space-x-8">
                <a href="#plans" class="text-gray-700 hover:text-orange-600 font-medium transition-colors">Plans</a>
                <a href="#calculator" class="text-gray-700 hover:text-orange-600 font-medium transition-colors">Calculator</a>
                <a href="#benefits" class="text-gray-700 hover:text-orange-600 font-medium transition-colors">Benefits</a>
                <a href="#contact" class="text-gray-700 hover:text-orange-600 font-medium transition-colors">Contact</a>
            </nav>
            <a href="#contact" class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-md font-medium btn-hover">Get Started</a>
        </div>
    </div>
</header>

<!-- Hero Section -->
<section class="hero-bg pt-16 min-h-screen flex items-center relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32 relative z-10">
        <div class="max-w-3xl">
            <span class="inline-block mb-4 bg-green-500 text-gray-900 px-4 py-1 rounded-full text-sm font-semibold">Growth Partner Program</span>
            <h1 class="text-5xl md:text-6xl font-bold text-white mb-6 leading-tight">
                Invest in JippyMart's Growth Journey
            </h1>
            <p class="text-xl text-orange-100 mb-8 leading-relaxed">
                Join our exclusive Growth Partner Program and earn fixed monthly returns while supporting JippyMart's expansion across new cities. Choose from Silver, Gold, or Diamond plans with flexible equity conversion options.
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="#plans" class="bg-green-500 hover:bg-green-400 text-gray-900 font-semibold text-lg px-8 py-3 rounded-md text-center btn-hover">Explore Plans</a>
                <a href="#calculator" class="border-2 border-white text-white hover:bg-white hover:text-orange-900 font-semibold text-lg px-8 py-3 rounded-md text-center btn-hover">Calculate Returns</a>
            </div>
        </div>
    </div>
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-10 animate-bounce-slow">
        <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
        </svg>
    </div>
</section>

<!-- Investment Plans -->
<section id="plans" class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Choose Your Investment Plan</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Three flexible investment options designed to match your financial goals and risk appetite
            </p>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Silver Plan -->
            <div class="bg-white rounded-lg shadow-lg card-hover relative">
                <div class="p-8">
                    <div class="text-center pb-8">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-gradient-to-br from-gray-400 to-gray-600 flex items-center justify-center">
                            <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold mb-2">Silver Plan</h3>
                        <div class="text-3xl font-bold text-gray-900 mt-2">
                            ₹1,00,000<span class="text-sm text-gray-500 font-normal">/month</span>
                        </div>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-green-600 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-gray-700">Monthly Investment: ₹1,00,000</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-green-600 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-gray-700">Interest Rate: 1% per month</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-green-600 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-gray-700">Total Investment: ₹12,00,000</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-green-600 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-gray-700">Total Interest (12M): ₹78,000</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-green-600 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-gray-700">Equity conversion option</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-green-600 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-gray-700">6-month exit plan available</span>
                        </li>
                    </ul>
                    <a href="#contact" class="block w-full bg-orange-600 hover:bg-orange-700 text-white py-3 rounded-md text-center font-medium btn-hover">Select Silver Plan</a>
                </div>
            </div>

            <!-- Gold Plan -->
            <div class="bg-white rounded-lg shadow-lg card-hover relative border-2 border-yellow-500">
                <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                    <span class="bg-yellow-500 text-gray-900 px-4 py-1 rounded-full text-sm font-semibold">Most Popular</span>
                </div>
                <div class="p-8">
                    <div class="text-center pb-8">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-gradient-to-br bg-yellow-500 bg-yellow-500 flex items-center justify-center">
                            <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold mb-2">Gold Plan</h3>
                        <div class="text-3xl font-bold text-gray-900 mt-2">
                            ₹2,50,000<span class="text-sm text-gray-500 font-normal">/month</span>
                        </div>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-green-600 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-gray-700">Monthly Investment: ₹2,50,000</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-green-600 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-gray-700">Interest Rate: 1.25% per month</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-green-600 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-gray-700">Total Investment: ₹30,00,000</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-green-600 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-gray-700">Total Interest (12M): ₹2,34,000</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-green-600 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-gray-700">Equity conversion option</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-green-600 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-gray-700">6-month exit plan available</span>
                        </li>
                    </ul>
                    <a href="#contact" class="block w-full bg-orange-600 hover:bg-orange-700 text-white py-3 rounded-md text-center font-medium btn-hover">Select Gold Plan</a>
                </div>
            </div>

            <!-- Diamond Plan -->
            <div class="bg-white rounded-lg shadow-lg card-hover relative">
                <div class="p-8">
                    <div class="text-center pb-8">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-gradient-to-br from-orange-400 to-orange-600 flex items-center justify-center">
                            <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold mb-2">Diamond Plan</h3>
                        <div class="text-3xl font-bold text-gray-900 mt-2">
                            ₹4,00,000<span class="text-sm text-gray-500 font-normal">/month</span>
                        </div>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-green-600 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-gray-700">Monthly Investment: ₹4,00,000</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-green-600 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-gray-700">Interest Rate: 1.5% per month</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-green-600 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-gray-700">Total Investment: ₹48,00,000</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-green-600 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-gray-700">Total Interest (12M): ₹4,32,000</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-green-600 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-gray-700">Equity conversion option</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-green-600 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-gray-700">6-month exit plan available</span>
                        </li>
                    </ul>
                    <a href="#contact" class="block w-full bg-orange-600 hover:bg-orange-700 text-white py-3 rounded-md text-center font-medium btn-hover">Select Diamond Plan</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Investment Calculator -->
<section id="calculator" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Investment Calculator</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Calculate your potential returns with our interactive investment calculator
            </p>
        </div>
        <div class="grid lg:grid-cols-2 gap-8">
            <!-- Calculator Input -->
            <div class="bg-white rounded-lg shadow-xl p-8">
                <div class="flex items-center mb-6">
                    <svg class="h-6 w-6 text-orange-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                    <h3 class="text-2xl font-bold">Investment Calculator</h3>
                </div>
                <p class="text-gray-600 mb-6">Calculate your potential returns</p>

                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Investment Plan</label>
                        <select id="calcPlan" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500">
                            <option value="silver">Silver Plan (1% monthly)</option>
                            <option value="gold">Gold Plan (1.25% monthly)</option>
                            <option value="diamond">Diamond Plan (1.5% monthly)</option>
                        </select>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-sm font-medium text-gray-700">Custom Monthly Investment</label>
                            <button id="toggleCustom" class="text-xs px-3 py-1 border border-gray-300 rounded-md hover:bg-gray-50">Use Custom Amount</button>
                        </div>
                        <input type="number" id="customAmount" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500 hidden" placeholder="Enter amount">
                        <div id="planAmount" class="text-2xl font-bold text-orange-600">₹1,00,000</div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-sm font-medium text-gray-700">Investment Duration</label>
                            <span id="durationDisplay" class="text-lg font-semibold text-orange-600">12 months</span>
                        </div>
                        <input type="range" id="duration" min="1" max="24" value="12" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer">
                        <div class="flex justify-between text-xs text-gray-500 mt-2">
                            <span>1 month</span>
                            <span>24 months</span>
                        </div>
                    </div>

                    <div class="pt-4 space-y-3 border-t">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Monthly Investment:</span>
                            <span id="displayMonthly" class="font-semibold">₹1,00,000</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Interest Rate:</span>
                            <span id="displayRate" class="font-semibold">1% per month</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Duration:</span>
                            <span id="displayDuration" class="font-semibold">12 months</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Calculator Results -->
            <div class="bg-gradient-to-br from-orange-50 to-white rounded-lg shadow-xl p-8">
                <div class="flex items-center mb-6">
                    <svg class="h-6 w-6 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <h3 class="text-2xl font-bold">Projected Returns</h3>
                </div>

                <div class="space-y-6">
                    <div class="bg-white rounded-lg p-6 border-2 border-orange-100">
                        <div class="text-sm text-gray-600 mb-1">Total Investment</div>
                        <div id="totalInvestment" class="text-3xl font-bold text-gray-900">₹12,00,000</div>
                    </div>

                    <div class="bg-white rounded-lg p-6 border-2 border-green-100">
                        <div class="text-sm text-gray-600 mb-1">Total Interest Earned</div>
                        <div id="totalInterest" class="text-3xl font-bold text-green-600">₹78,000</div>
                    </div>

                    <div class="bg-gradient-to-br from-orange-600 to-orange-500 rounded-lg p-6 text-white">
                        <div class="text-sm text-orange-100 mb-1">Total Amount (Investment + Interest)</div>
                        <div id="totalAmount" class="text-4xl font-bold">₹12,78,000</div>
                    </div>

                    <div class="bg-white rounded-lg p-4 border">
                        <h4 class="font-semibold mb-3 text-gray-900">Monthly Breakdown (Last 3 Months)</h4>
                        <div id="monthlyBreakdown" class="space-y-2">
                            <!-- Will be populated by JavaScript -->
                        </div>
                    </div>

                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <p class="text-sm text-green-800">
                            <strong>Note:</strong> Calculations are based on simple interest. Actual returns may vary based on investment timing and plan terms.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Continue in next part due to length... --><!-- This file continues the HTML from index.html -->

{{--<!-- Month-by-Month Interest Table -->--}}
{{--<section class="py-24 bg-gray-50">--}}
{{--    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">--}}
{{--        <div class="text-center mb-16">--}}
{{--            <h2 class="text-4xl font-bold text-gray-900 mb-4">Month-by-Month Interest Breakdown</h2>--}}
{{--            <p class="text-xl text-gray-600 max-w-3xl mx-auto">--}}
{{--                Transparent view of your accumulated interest over the 12-month period--}}
{{--            </p>--}}
{{--        </div>--}}
{{--        <div class="bg-white rounded-lg shadow-lg overflow-hidden">--}}
{{--            <div class="overflow-x-auto">--}}
{{--                <table class="w-full">--}}
{{--                    <thead class="bg-orange-600 text-white">--}}
{{--                    <tr>--}}
{{--                        <th class="px-6 py-4 text-left font-semibold">Month</th>--}}
{{--                        <th class="px-6 py-4 text-right font-semibold">Silver Plan (1%)</th>--}}
{{--                        <th class="px-6 py-4 text-right font-semibold">Gold Plan (1.25%)</th>--}}
{{--                        <th class="px-6 py-4 text-right font-semibold">Diamond Plan (1.5%)</th>--}}
{{--                    </tr>--}}
{{--                    </thead>--}}
{{--                    <tbody class="divide-y divide-gray-200">--}}
{{--                    <tr class="hover:bg-gray-50"><td class="px-6 py-4 font-medium text-gray-900">1</td><td class="px-6 py-4 text-right text-gray-700">₹1,000</td><td class="px-6 py-4 text-right text-gray-700">₹3,125</td><td class="px-6 py-4 text-right text-gray-700">₹6,000</td></tr>--}}
{{--                    <tr class="hover:bg-gray-50"><td class="px-6 py-4 font-medium text-gray-900">2</td><td class="px-6 py-4 text-right text-gray-700">₹2,000</td><td class="px-6 py-4 text-right text-gray-700">₹6,250</td><td class="px-6 py-4 text-right text-gray-700">₹12,000</td></tr>--}}
{{--                    <tr class="hover:bg-gray-50"><td class="px-6 py-4 font-medium text-gray-900">3</td><td class="px-6 py-4 text-right text-gray-700">₹3,000</td><td class="px-6 py-4 text-right text-gray-700">₹9,375</td><td class="px-6 py-4 text-right text-gray-700">₹18,000</td></tr>--}}
{{--                    <tr class="hover:bg-gray-50"><td class="px-6 py-4 font-medium text-gray-900">4</td><td class="px-6 py-4 text-right text-gray-700">₹4,000</td><td class="px-6 py-4 text-right text-gray-700">₹12,500</td><td class="px-6 py-4 text-right text-gray-700">₹24,000</td></tr>--}}
{{--                    <tr class="hover:bg-gray-50"><td class="px-6 py-4 font-medium text-gray-900">5</td><td class="px-6 py-4 text-right text-gray-700">₹5,000</td><td class="px-6 py-4 text-right text-gray-700">₹15,625</td><td class="px-6 py-4 text-right text-gray-700">₹30,000</td></tr>--}}
{{--                    <tr class="hover:bg-gray-50"><td class="px-6 py-4 font-medium text-gray-900">6</td><td class="px-6 py-4 text-right text-gray-700">₹6,000</td><td class="px-6 py-4 text-right text-gray-700">₹18,750</td><td class="px-6 py-4 text-right text-gray-700">₹36,000</td></tr>--}}
{{--                    <tr class="hover:bg-gray-50"><td class="px-6 py-4 font-medium text-gray-900">7</td><td class="px-6 py-4 text-right text-gray-700">₹7,000</td><td class="px-6 py-4 text-right text-gray-700">₹21,875</td><td class="px-6 py-4 text-right text-gray-700">₹42,000</td></tr>--}}
{{--                    <tr class="hover:bg-gray-50"><td class="px-6 py-4 font-medium text-gray-900">8</td><td class="px-6 py-4 text-right text-gray-700">₹8,000</td><td class="px-6 py-4 text-right text-gray-700">₹25,000</td><td class="px-6 py-4 text-right text-gray-700">₹48,000</td></tr>--}}
{{--                    <tr class="hover:bg-gray-50"><td class="px-6 py-4 font-medium text-gray-900">9</td><td class="px-6 py-4 text-right text-gray-700">₹9,000</td><td class="px-6 py-4 text-right text-gray-700">₹28,125</td><td class="px-6 py-4 text-right text-gray-700">₹54,000</td></tr>--}}
{{--                    <tr class="hover:bg-gray-50"><td class="px-6 py-4 font-medium text-gray-900">10</td><td class="px-6 py-4 text-right text-gray-700">₹10,000</td><td class="px-6 py-4 text-right text-gray-700">₹31,250</td><td class="px-6 py-4 text-right text-gray-700">₹60,000</td></tr>--}}
{{--                    <tr class="hover:bg-gray-50"><td class="px-6 py-4 font-medium text-gray-900">11</td><td class="px-6 py-4 text-right text-gray-700">₹11,000</td><td class="px-6 py-4 text-right text-gray-700">₹34,375</td><td class="px-6 py-4 text-right text-gray-700">₹66,000</td></tr>--}}
{{--                    <tr class="hover:bg-gray-50"><td class="px-6 py-4 font-medium text-gray-900">12</td><td class="px-6 py-4 text-right text-gray-700">₹12,000</td><td class="px-6 py-4 text-right text-gray-700">₹37,500</td><td class="px-6 py-4 text-right text-gray-700">₹72,000</td></tr>--}}
{{--                    <tr class="bg-orange-50 font-bold"><td class="px-6 py-4 text-gray-900">Total Interest (12 Months)</td><td class="px-6 py-4 text-right text-orange-600">₹78,000</td><td class="px-6 py-4 text-right text-orange-600">₹2,34,000</td><td class="px-6 py-4 text-right text-orange-600">₹4,32,000</td></tr>--}}
{{--                    </tbody>--}}
{{--                </table>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</section>--}}

<!-- Exit Plan Table -->
<section class="py-15 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">6-Month Exit Plan</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Additional earning opportunity with 0.60% monthly interest during the exit period
            </p>
        </div>
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold">Plan</th>
                        <th class="px-6 py-4 text-right font-semibold">Invested Amount</th>
                        <th class="px-6 py-4 text-right font-semibold">Monthly Exit Interest (0.60%)</th>
                        <th class="px-6 py-4 text-right font-semibold">6-Month Exit Interest</th>
                        <th class="px-6 py-4 text-right font-semibold">Total Return (12M + Exit)</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    <tr class="hover:bg-gray-50"><td class="px-6 py-4 font-medium text-gray-900">Silver</td><td class="px-6 py-4 text-right text-gray-700">₹12,00,000</td><td class="px-6 py-4 text-right text-gray-700">₹7,200</td><td class="px-6 py-4 text-right text-gray-700">₹43,200</td><td class="px-6 py-4 text-right font-bold text-green-600">₹1,21,200</td></tr>
                    <tr class="hover:bg-gray-50"><td class="px-6 py-4 font-medium text-gray-900">Gold</td><td class="px-6 py-4 text-right text-gray-700">₹30,00,000</td><td class="px-6 py-4 text-right text-gray-700">₹18,000</td><td class="px-6 py-4 text-right text-gray-700">₹1,08,000</td><td class="px-6 py-4 text-right font-bold text-green-600">₹3,42,000</td></tr>
                    <tr class="hover:bg-gray-50"><td class="px-6 py-4 font-medium text-gray-900">Diamond</td><td class="px-6 py-4 text-right text-gray-700">₹48,00,000</td><td class="px-6 py-4 text-right text-gray-700">₹28,800</td><td class="px-6 py-4 text-right text-gray-700">₹1,72,800</td><td class="px-6 py-4 text-right font-bold text-green-600">₹6,04,800</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- Key Benefits -->
<section id="benefits" class="py-24 bg-gradient-to-br from-orange-50 to-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Why Choose Our Growth Partner Program?</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Comprehensive benefits designed to maximize your investment returns and partnership experience
            </p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Benefit Cards -->
            <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-all">
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="h-6 w-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                </div>
                <h3 class="text-xl font-bold mb-2">Fixed Monthly Returns</h3>
                <p class="text-gray-600">Guaranteed monthly interest payouts directly to your account</p>
            </div>
            <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-all">
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="h-6 w-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                </div>
                <h3 class="text-xl font-bold mb-2">Equity Conversion</h3>
                <p class="text-gray-600">Optional conversion to equity shares after 12 months</p>
            </div>
            <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-all">
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="h-6 w-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold mb-2">Flexible Exit</h3>
                <p class="text-gray-600">Additional 6-month earning window with 0.60% monthly interest</p>
            </div>
            <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-all">
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="h-6 w-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                </div>
                <h3 class="text-xl font-bold mb-2">Transparent Returns</h3>
                <p class="text-gray-600">Easy-to-track returns with detailed month-by-month breakdown</p>
            </div>
            <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-all">
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="h-6 w-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold mb-2">Support Expansion</h3>
                <p class="text-gray-600">Help JippyMart expand into new cities across India</p>
            </div>
            <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-all">
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="h-6 w-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <h3 class="text-xl font-bold mb-2">Secure Investment</h3>
                <p class="text-gray-600">Backed by JippyMart's growing retail network and business model</p>
            </div>
        </div>
    </div>
</section>

<!-- Terms & Conditions -->
<section class="py-24 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Terms & Conditions</h2>
        </div>
        <div class="space-y-4">
            <div class="border rounded-lg bg-gray-50">
                <button class="accordion-trigger w-full px-6 py-4 text-left flex justify-between items-center">
                    <span class="text-lg font-semibold">Investment Commitment</span>
                    <svg class="w-5 h-5 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div class="accordion-content px-6 pb-0">
                    <p class="text-gray-700 leading-relaxed pb-4">Minimum commitment period is 12 months. Monthly investments must be made as per the chosen plan (Silver, Gold, or Diamond) on the agreed schedule.</p>
                </div>
            </div>
            <div class="border rounded-lg bg-gray-50">
                <button class="accordion-trigger w-full px-6 py-4 text-left flex justify-between items-center">
                    <span class="text-lg font-semibold">Interest Payment</span>
                    <svg class="w-5 h-5 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div class="accordion-content px-6 pb-0">
                    <p class="text-gray-700 leading-relaxed pb-4">Monthly interest will be credited directly to the investor's registered bank account within 5 business days of each month's completion. Interest rates are fixed and guaranteed for the 12-month period.</p>
                </div>
            </div>
            <div class="border rounded-lg bg-gray-50">
                <button class="accordion-trigger w-full px-6 py-4 text-left flex justify-between items-center">
                    <span class="text-lg font-semibold">Equity Conversion</span>
                    <svg class="w-5 h-5 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div class="accordion-content px-6 pb-0">
                    <p class="text-gray-700 leading-relaxed pb-4">After completing the 12-month investment period, investors have the option to convert their investment into equity shares. Conversion is subject to company valuation at the time of conversion and regulatory compliance requirements.</p>
                </div>
            </div>
            <div class="border rounded-lg bg-gray-50">
                <button class="accordion-trigger w-full px-6 py-4 text-left flex justify-between items-center">
                    <span class="text-lg font-semibold">Exit Plan</span>
                    <svg class="w-5 h-5 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div class="accordion-content px-6 pb-0">
                    <p class="text-gray-700 leading-relaxed pb-4">If investors choose not to convert to equity, they can opt for the exit plan. Exit requests will be processed within 6 months, during which investors will continue to earn 0.60% monthly interest on their invested amount.</p>
                </div>
            </div>
            <div class="border rounded-lg bg-gray-50">
                <button class="accordion-trigger w-full px-6 py-4 text-left flex justify-between items-center">
                    <span class="text-lg font-semibold">Risk Disclosure</span>
                    <svg class="w-5 h-5 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div class="accordion-content px-6 pb-0">
                    <p class="text-gray-700 leading-relaxed pb-4">Investment in the Growth Partner Program involves risks associated with business expansion. While JippyMart maintains strong operational fundamentals, investors should understand that returns are subject to the company's continued business performance.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form -->
<section id="contact" class="py-24 bg-gradient-to-br from-orange-500 to-orange-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12 items-start">
            <div class="text-white">
                <h2 class="text-4xl font-bold mb-6">Get Started Today</h2>
                <p class="text-xl text-orange-100 mb-8 leading-relaxed">
                    Join hundreds of successful investors who are already partnering with JippyMart's growth story. Fill out the form and our investment team will contact you within 24 hours.
                </p>
                <div class="space-y-6">
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-orange-500 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg mb-1">Email</h3>
                            <a href="mailto:mohan@jippymart.in" class="text-orange-200 hover:text-white transition-colors">mohan@jippymart.in</a>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-orange-500 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg mb-1">Phone</h3>
                            <a href="tel:+919876543210" class="text-orange-200 hover:text-white transition-colors">+91-98765 43210</a>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-orange-500 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg mb-1">Location</h3>
                            <p class="text-orange-200">JippyMart Headquarters<br>Ongole, Andhra Pradesh</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-2xl p-8">
                <form id="contactForm" class="space-y-6">
                    <div>
                        <label for="fullName" class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                        <input type="text" id="fullName" name="fullName" required class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500" placeholder="Enter your full name">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                        <input type="email" id="email" name="email" required class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500" placeholder="your.email@example.com">
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" required class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500" placeholder="+91-XXXXX XXXXX">
                    </div>
                    <div>
                        <label for="plan" class="block text-sm font-medium text-gray-700 mb-2">Interested Plan *</label>
                        <select id="plan" name="plan" required class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500">
                            <option value="">Select an investment plan</option>
                            <option value="silver">Silver Plan - ₹1,00,000/month</option>
                            <option value="gold">Gold Plan - ₹2,50,000/month</option>
                            <option value="diamond">Diamond Plan - ₹4,00,000/month</option>
                            <option value="custom">Custom Plan</option>
                        </select>
                    </div>
                    <div>
                        <label for="investmentAmount" class="block text-sm font-medium text-gray-700 mb-2">Expected Investment Amount</label>
                        <input type="text" id="investmentAmount" name="investmentAmount" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500" placeholder="₹ (Optional)">
                    </div>
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message / Questions</label>
                        <textarea id="message" name="message" rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-orange-500 resize-none" placeholder="Tell us more about your investment goals or any questions you have..."></textarea>
                    </div>
                    <button type="submit" id="submitBtn" class="w-full bg-green-500 hover:bg-green-400 text-gray-900 font-semibold text-lg py-4 rounded-md btn-hover">
                        Submit Inquiry
                    </button>
                    <p class="text-sm text-gray-600 text-center">
                        By submitting this form, you agree to be contacted by our investment team regarding the Growth Partner Program.
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-gray-900 text-gray-300 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-4 gap-8 mb-8">
            <div>
                <div class="flex items-center mb-4">
                    <!-- Logo Image -->
                    <img src="{{ asset('img/jippy_mart.svg') }}" alt="JippyMart Logo" class="h-10 w-auto">

                </div>
                <p class="text-gray-400">Building India's most trusted retail network with innovative growth partnerships.</p>
            </div>
            <div>
                <h3 class="text-white font-semibold mb-4">Quick Links</h3>
                <ul class="space-y-2">
                    <li><a href="#plans" class="hover:text-white transition-colors">Investment Plans</a></li>
                    <li><a href="#calculator" class="hover:text-white transition-colors">Calculator</a></li>
                    <li><a href="#benefits" class="hover:text-white transition-colors">Benefits</a></li>
                    <li><a href="#contact" class="hover:text-white transition-colors">Contact</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-white font-semibold mb-4">Investment Plans</h3>
                <ul class="space-y-2">
                    <li class="hover:text-white transition-colors cursor-pointer">Silver Plan</li>
                    <li class="hover:text-white transition-colors cursor-pointer">Gold Plan</li>
                    <li class="hover:text-white transition-colors cursor-pointer">Diamond Plan</li>
                </ul>
            </div>
            <div>
                <h3 class="text-white font-semibold mb-4">Legal</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('terms') }}" class="hover:text-orange-500 transition-colors cursor-pointer">
                            Terms & Conditions
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('privacy') }}" class="hover:text-orange-500 transition-colors cursor-pointer">
                            Privacy Policy
                        </a>
                    </li>
                    <li class="hover:text-white transition-colors cursor-pointer">Investment Agreement</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-800 pt-8 text-center text-gray-400">
            <p>&copy; 2026 JippyMart. All rights reserved. Investment subject to market risks.</p>
        </div>
    </div>
</footer>

<script>
    // Investment Calculator JavaScript
    const plans = {
        silver: { monthly: 100000, rate: 1.0 },
        gold: { monthly: 250000, rate: 1.25 },
        diamond: { monthly: 400000, rate: 1.5 }
    };

    let useCustom = false;
    let currentPlan = 'silver';
    let duration = 12;
    let customAmount = 0;

    function formatCurrency(num) {
        return '₹' + num.toLocaleString('en-IN');
    }

    function calculateReturns() {
        const plan = plans[currentPlan];
        const monthlyAmount = useCustom && customAmount > 0 ? customAmount : plan.monthly;
        const rate = plan.rate / 100;

        let totalInvested = 0;
        let totalInterest = 0;
        const breakdown = [];

        for (let month = 1; month <= duration; month++) {
            totalInvested += monthlyAmount;
            const monthlyInterest = totalInvested * rate;
            totalInterest += monthlyInterest;
            breakdown.push({ month, monthlyInterest, cumulativeInterest: totalInterest });
        }

        document.getElementById('totalInvestment').textContent = formatCurrency(totalInvested);
        document.getElementById('totalInterest').textContent = formatCurrency(Math.round(totalInterest));
        document.getElementById('totalAmount').textContent = formatCurrency(totalInvested + Math.round(totalInterest));

        document.getElementById('displayMonthly').textContent = formatCurrency(monthlyAmount);
        document.getElementById('displayRate').textContent = plan.rate + '% per month';
        document.getElementById('displayDuration').textContent = duration + ' months';

        const last3 = breakdown.slice(-3);
        const breakdownHTML = last3.map(m => `
                <div class="flex justify-between text-sm py-2 border-b last:border-b-0">
                    <span class="text-gray-600">Month ${m.month}</span>
                    <div class="text-right">
                        <div class="font-semibold text-gray-900">${formatCurrency(Math.round(m.monthlyInterest))}</div>
                        <div class="text-xs text-gray-500">Cumulative: ${formatCurrency(Math.round(m.cumulativeInterest))}</div>
                    </div>
                </div>
            `).join('');
        document.getElementById('monthlyBreakdown').innerHTML = breakdownHTML;
    }

    document.getElementById('calcPlan').addEventListener('change', function(e) {
        currentPlan = e.target.value;
        const plan = plans[currentPlan];
        document.getElementById('planAmount').textContent = formatCurrency(plan.monthly);
        calculateReturns();
    });

    document.getElementById('toggleCustom').addEventListener('click', function() {
        useCustom = !useCustom;
        const customInput = document.getElementById('customAmount');
        const planAmount = document.getElementById('planAmount');

        if (useCustom) {
            customInput.classList.remove('hidden');
            planAmount.classList.add('hidden');
            this.textContent = 'Use Plan Default';
        } else {
            customInput.classList.add('hidden');
            planAmount.classList.remove('hidden');
            this.textContent = 'Use Custom Amount';
        }
        calculateReturns();
    });

    document.getElementById('customAmount').addEventListener('input', function(e) {
        customAmount = parseInt(e.target.value) || 0;
        calculateReturns();
    });

    document.getElementById('duration').addEventListener('input', function(e) {
        duration = parseInt(e.target.value);
        document.getElementById('durationDisplay').textContent = duration + ' months';
        calculateReturns();
    });

    // Accordion JavaScript
    document.querySelectorAll('.accordion-trigger').forEach(button => {
        button.addEventListener('click', function() {
            const content = this.nextElementSibling;
            const icon = this.querySelector('svg');

            content.classList.toggle('active');
            icon.classList.toggle('rotate-180');
        });
    });

    // Contact Form JavaScript
    document.getElementById('contactForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Sending...';

        const formData = {
            fullName: document.getElementById('fullName').value,
            email: document.getElementById('email').value,
            phone: document.getElementById('phone').value,
            plan: document.getElementById('plan').value,
            investmentAmount: document.getElementById('investmentAmount').value,
            message: document.getElementById('message').value
        };

        try {
            const response = await fetch('/api/send-inquiry', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(formData)
            });

            const result = await response.json();

            if (response.ok) {
                // Show success toast
                const toast = document.getElementById('toast');
                document.getElementById('toast-title').textContent = 'Success!';
                document.getElementById('toast-message').textContent = 'We will reach you soon';
                toast.classList.add('show');
                setTimeout(() => toast.classList.remove('show'), 5000);

                // Reset form
                document.getElementById('contactForm').reset();
            } else {
                throw new Error(result.message || 'Failed to send inquiry');
            }
        } catch (error) {
            alert('Error: ' + error.message);
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Submit Inquiry';
        }
    });

    // Initialize calculator
    calculateReturns();
</script>
</body>
</html>
