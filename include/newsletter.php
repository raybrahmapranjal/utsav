<!-- td-cta-area-start -->
<div class="td-cta-area grey-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="td-cta-2-wrap bg-position" data-background="assets/img/cta/cta-bg.png">
                    <div class="row align-items-end">
                        <div class="col-lg-5">
                            <div class="td-cta-2-content mb-20">
                                <span class="td-cta-2-subtitle d-inline-block mb-5">Don’t Miss Our Future Updates!</span>
                                <h2 class="td-cta-2-title">Get Subscribed Today!</h2>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="td-cta-2-form mb-25">
                                <form id="subscribeForm" class="p-relative">
                                    <input id="email" class="td-input" type="text" placeholder="Your E-mail Address" >
                                    <button class="cta-btn" type="submit">Subscribe</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Toast -->
    <!-- Bootstrap Toast at top-right -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 9999;">
    <div id="responseToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="3000">
        <div class="toast-body" id="toastMessage" style="color:white"></div>
    </div>
</div>

</div>
<!-- td-cta-area-end -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- jQuery + Bootstrap JS required -->
<script>
$(function () {

    function showToast(message, type) {
        let toastEl = document.getElementById("responseToast");
        let toastMsg = document.getElementById("toastMessage");
        let toast = new bootstrap.Toast(toastEl);

        toastMsg.innerHTML = message;
        toastEl.classList.remove("bg-success", "bg-danger");
        toastEl.classList.add(type === "success" ? "bg-success" : "bg-danger");
        toast.show();
    }

    // Form submit handler
    $("#subscribeForm").on("submit", function(e){
        e.preventDefault(); // Prevent page reload

        let emailInput = $("#email");
        let email = emailInput.val().trim();
        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        // Reset validation classes
        emailInput.removeClass("is-invalid is-valid");

        // Validation
        if (!email) {
            emailInput.addClass("is-invalid");
            showToast("Email is required!", "error");
            return;
        }

        if (!emailPattern.test(email)) {
            emailInput.addClass("is-invalid");
            showToast("Invalid email address!", "error");
            return;
        }

        // AJAX request
        $.ajax({
            url: "xhr/subscribe", // Your PHP script
            type: "POST",
            data: { email: email },
            dataType: "json",
            success: function(res) {
                if (res.successMessage) {
                    showToast(res.successMessage, "success");
                    $("#subscribeForm")[0].reset();
                    emailInput.removeClass("is-valid is-invalid");
                } else if (res.errorMessage) {
                    showToast(res.errorMessage, "error");
                }
            },
            error: function() {
                showToast("Something went wrong.", "error");
            }
        });
    });
});
</script>
<script>
window.addEventListener('load', function() {
    const subscribeForm = document.getElementById('subscribeForm');
    if(subscribeForm) {
        subscribeForm.reset(); // Clears all inputs
        // Also remove any validation classes
        const emailInput = document.getElementById('email');
        emailInput.classList.remove('is-valid', 'is-invalid');
    }
});
</script>
