<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Khalansa') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">

    <script>
    
    let currentStep = 0;  // Step pertama
    const steps = document.getElementsByClassName("step");
    const stepIndicators = document.getElementsByClassName("step-indicator");

    function showStep(step) {
        for (let i = 0; i < steps.length; i++) {
            steps[i].style.display = "none";  // Sembunyikan semua langkah
        }
        steps[step].style.display = "block";  // Tampilkan langkah saat ini
        updateStepIndicator(step);  // Update step indicator
        document.getElementById("prevBtn").style.display = step === 0 ? "none" : "inline";
        document.getElementById("nextBtn").innerHTML = step === steps.length - 1 ? "Submit" : "Next";
    }

    function nextPrev(n) {
        if (n === 1 && !validateForm()) return false; // Validate before moving to next step
        steps[currentStep].style.display = "none";
        currentStep += n;
        if (currentStep >= steps.length) {
            document.getElementById("multiStepForm").submit();
            return false;
        }
        if (currentStep < 0) {
            currentStep = 0;
        }
        showStep(currentStep);
    }

    function goToStep(step) {
        if (step < 0 || step >= steps.length) return;
        steps[currentStep].style.display = "none";  // Sembunyikan langkah saat ini
        currentStep = step;  // Ubah langkah saat ini
        showStep(currentStep);  // Tampilkan langkah baru
    }

    function updateStepIndicator(step) {
        for (let i = 0; i < stepIndicators.length; i++) {
            stepIndicators[i].classList.remove("bg-dasar2", "text-white", "active-step");
            stepIndicators[i].classList.add("inactive-step");
        }
        stepIndicators[step].classList.add("bg-dasar2", "text-white", "active-step");
        stepIndicators[step].classList.remove("inactive-step");
        // Untuk layar kecil, hanya tampilkan indikator langkah yang aktif
        if (window.innerWidth <= 1024) {
            for (let i = 0; i < stepIndicators.length; i++) {
                stepIndicators[i].style.display = "none";
            }
            stepIndicators[step].style.display = "flex";
        } else {
            for (let i = 0; i < stepIndicators.length; i++) {
                stepIndicators[i].style.display = "flex";
            }
        }
    }

    function validateForm() {
        let isValid = true;
        const inputs = steps[currentStep].querySelectorAll('input, textarea');
        inputs.forEach(input => {
            if (!input.checkValidity()) {
                isValid = false;
                input.classList.add('invalid');
            } else {
                input.classList.remove('invalid');
            }
        });
        return isValid;
    }

    // Initialize the first step
    showStep(currentStep);

    // Update step indicators on window resize
    window.addEventListener('resize', () => updateStepIndicator(currentStep));

    document.getElementById("nextBtn").addEventListener("click", function() { nextPrev(1); });
    document.getElementById("prevBtn").addEventListener("click", function() { nextPrev(-1); });

    Array.from(stepIndicators).forEach((indicator, index) => {
        indicator.addEventListener("click", function() { goToStep(index); });
    });
</script>
    <x-logo-horizontal></x-logo-horizontal>
    <x-alur-pbn></x-alur-pbn>
        {{ $slot }} 
    </body>
</html>
