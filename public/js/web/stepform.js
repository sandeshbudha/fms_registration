$(document).ready(function() {
    var currentStep = 0;
    var steps = $(".form-step");
    var stepIndicators = $("#stepIndicator div");

    function showStep(step) {
        steps.removeClass("active").eq(step).addClass("active");
        stepIndicators.removeClass("active").eq(step).addClass("active");
    }

    function validateStep(step) {
        var isValid = true;
        steps.eq(step).find("input, select, textarea").each(function() {
            if ($(this).prop("required")) {
                if (!$(this).val() || $(this).val().trim() === "") {
                    $(this)[0].reportValidity();
                    isValid = false;
                    return false;
                }
            }
        });
        return isValid;
    }

    $(".next-step").click(function() {
        if (validateStep(currentStep)) {
            if (currentStep < steps.length - 1) {
                currentStep++;
                showStep(currentStep);
            }
        }
    });

    $(".prev-step").click(function() {
        if (currentStep > 0) {
            currentStep--;
            showStep(currentStep);
        }
    });

    stepIndicators.click(function() {
        var targetStep = $(this).data("step");
        var canGo = true;
        for (var i = 0; i < targetStep; i++) {
            if (!validateStep(i)) {
                canGo = false;
                break;
            }
        }
        if (canGo) {
            currentStep = targetStep;
            showStep(currentStep);
        }
    });

    $("#registrationForm").submit(function(e) {
        e.preventDefault();
        if (validateStep(currentStep)) {
            alert("Form Submitted Successfully!");
        }
    });

    showStep(currentStep);
});
