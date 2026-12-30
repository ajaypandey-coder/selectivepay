                                                                                                            
const otpModalElement = document.getElementById('otpModal');

const otpModal = new bootstrap.Modal(otpModalElement);

const verificationMethod =
    document.getElementById('verificationMethod');


// BUTTONS

const emailVerifyBtn =
    document.getElementById('emailVerifyBtn');

const mobileVerifyBtn =
    document.getElementById('mobileVerifyBtn');

const verifyOtpBtn =
    document.getElementById('verifyOtpBtn');

const resendOtpBtn =
    document.getElementById('resendOtp');


//    OTP INPUTS

const otpInputs =
    document.querySelectorAll('.otp-input');


// BUTTON LOADER HELPER

function showButtonLoader(button) {

    if (!button) return;

    button.disabled = true;

    const btnText =
        button.querySelector('.btn-text');

    const btnLoader =
        button.querySelector('.btn-loader');

    if (btnText) {
        btnText.classList.add('d-none');
    }

    if (btnLoader) {
        btnLoader.classList.remove('d-none');
    }
}


function hideButtonLoader(button) {

    if (!button) return;

    button.disabled = false;

    const btnText =
        button.querySelector('.btn-text');

    const btnLoader =
        button.querySelector('.btn-loader');

    if (btnText) {
        btnText.classList.remove('d-none');
    }

    if (btnLoader) {
        btnLoader.classList.add('d-none');
    }
}


//   EMAIL VERIFY

if (emailVerifyBtn) {

    emailVerifyBtn.addEventListener('click', function() {

        const emailInput =
            document.getElementById('emailInput');

        const email =
            emailInput.value.trim();

        if (!email) {
            emailInput.focus();
            return;
        }

        sendOtp('email', email, this);

       /* 
       // Show loader
        showButtonLoader(this);

        setTimeout(() => {

            verificationMethod.textContent = 'email';

            otpModal.show();

            // Hide loader
            hideButtonLoader(this);

        }, 1000); */

    });

}


//    MOBILE VERIFY

if (mobileVerifyBtn) {

    mobileVerifyBtn.addEventListener('click', function() {

        const mobileInput =
            document.getElementById('mobileInput');

        const mobile =
            mobileInput.value.trim();

        if (!mobile) {
            mobileInput.focus();
            return;
        }
         sendOtp('mobile', mobile, this);
        /* 
        // Show loader
        showButtonLoader(this);

        setTimeout(() => {

            verificationMethod.textContent = 'mobile number';

            otpModal.show();

            // Hide loader
            hideButtonLoader(this);

        }, 1000); */

    });

}


//   OTP INPUT

otpInputs.forEach((input, index) => {

    input.addEventListener('input', function() {

        // Only numbers
        this.value =
            this.value.replace(/\D/g, '');


        // Move to next input
        if (
            this.value &&
            index < otpInputs.length - 1
        ) {

            otpInputs[index + 1].focus();

        }

    });


    //    BACKSPACE

    input.addEventListener('keydown', function(e) {

        if (
            e.key === 'Backspace' &&
            !this.value &&
            index > 0
        ) {

            otpInputs[index - 1].focus();

        }

    });


    //  ARROW LEFT

    input.addEventListener('keydown', function(e) {

        if (
            e.key === 'ArrowLeft' &&
            index > 0
        ) {

            otpInputs[index - 1].focus();

        }

    });


    //     ARROW RIGHT

    input.addEventListener('keydown', function(e) {

        if (
            e.key === 'ArrowRight' &&
            index < otpInputs.length - 1
        ) {

            otpInputs[index + 1].focus();

        }

    });

});


/* PASTE OTP */

const otpContainer =
    document.getElementById('otpInputs');


if (otpContainer) {

    otpContainer.addEventListener('paste', function(e) {

        e.preventDefault();


        const pastedData =
            e.clipboardData
            .getData('text')
            .replace(/\D/g, '')
            .slice(0, 6);


        pastedData
            .split('')
            .forEach((number, index) => {

                if (otpInputs[index]) {

                    otpInputs[index].value =
                        number;

                }

            });


        // Focus last filled input
        if (pastedData.length > 0) {

            const focusIndex =
                Math.min(
                    pastedData.length,
                    otpInputs.length - 1
                );

            otpInputs[focusIndex].focus();

        }

    });

}


/* VERIFY OTP */

if (verifyOtpBtn) {

    verifyOtpBtn.addEventListener('click', function() {

        const button = this;
        let otp = '';
        // Get OTP
        otpInputs.forEach(input => {
            otp += input.value;
        });

        // OTP VALIDATION
        if (otp.length !== 6) {
            otpInputs[0].focus();
            return;
        }
        // SHOW LOADER
        button.disabled = true;

        const btnText =
            button.querySelector('.btn-text');

        const btnLoader =
            button.querySelector('.btn-loader');

        const btnSuccess =
            button.querySelector('.btn-success-state');

        btnText.classList.add('d-none');

        btnLoader.classList.remove('d-none');

        const type = verificationMethod.textContent === 'email' ? 'email': 'mobile';

        const value = type === 'email'
            ? document.getElementById('emailInput').value.trim()
            : document.getElementById('mobileInput').value.trim();

        verifyOtp(type, value, otp, this, btnSuccess, btnLoader);
    });

}


/* RESEND OTP */

if (resendOtpBtn) {

    resendOtpBtn.addEventListener('click', function() {

        const button = this;

        button.disabled = true;

        const originalText =
            button.textContent;

        button.textContent =
            'Sending...';

        setTimeout(() => {

            button.disabled = false;

            button.textContent =
                originalText;

            console.log('OTP Resent');

        }, 1000);

    });

}


/* CLEAR OTP WHEN MODAL CLOSES */

if (otpModalElement) {

    otpModalElement.addEventListener(
        'hidden.bs.modal',
        function() {

            otpInputs.forEach(input => {

                input.value = '';

            });


            // Focus first OTP input
            if (otpInputs.length > 0) {

                otpInputs[0].blur();

            }


            // Reset verify OTP button
            hideButtonLoader(verifyOtpBtn);

        }
    );

}


/* AUTO FOCUS OTP WHEN MODAL OPENS */

if (otpModalElement) {

    otpModalElement.addEventListener(
        'shown.bs.modal',
        function() {

            if (otpInputs.length > 0) {

                setTimeout(() => {

                    otpInputs[0].focus();

                }, 100);

            }

        }
    );

}

function sendOtp(type, value, button) {

    showButtonLoader(button);
    $("#message").text("");

    $.ajax({
        url: otpUrl,
        type: "POST",
        data: {
            _token: csrfToken,
            type: type,
            value: value
        },
        success: function(response) {

            if (response.success) {

                verificationMethod.textContent =
                    type === 'email' ? 'email' : 'mobile number';

                otpModal.show();

            } else {
                $("#message").text(response.message || 'Unable to send OTP.');
                //alert(response.message || 'Unable to send OTP.');
            }
        },
        error: function(xhr) {

            let message = 'Something went wrong. Please try again.';

            if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            }
             $("#message").text(message);
        },
        complete: function() {
            hideButtonLoader(button);
        }
    });
}

function verifyOtp(type, value, otp, button, btnSuccess, btnLoader) {

    showButtonLoader(button);
     $("#messageVerify").text("");

    fetch(verifyOtpUrl, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": csrfToken,
            "Accept": "application/json"
        },
        body: JSON.stringify({
            type: type,
            value: value,
            otp: otp
        })
    })
    .then(response => response.json())
    .then(response => {

       if (response.success) {

        otpModal.hide();
        //console.log("response : ", response);
        btnLoader.classList.add('d-none');
        btnSuccess.classList.remove('d-none');
        button.classList.add('verified');
        button.disabled = true;
        setTimeout(() => {
            window.location.href = response.redirect;
        }, 500);
       

    } else {
        $("#messageVerify").text(
            response.message || 'Invalid OTP.'
        );
    }
    })
    .catch(error => {
        console.error(error);
         $("#messageVerify").text('Something went wrong. Please try again.');
    })
    .finally(() => {
        hideButtonLoader(button);
    });
}