jQuery(document).ready(function($) {
    $("#form-contacto").validate({
        rules: {
            nombre: {
                required: true,
                minlength: 2
            },
            apellido: {
                required: true,
                minlength: 2
            },
            email: {
                required: true,
                email: true
            },
            telefono: {
                required: true,
                maxlength: 15,
                minlength: 8
            },
            motivo: {
                required: true,
            },
            comentario: {
                required: true,
            },
            politica: {
                required: true,
            },
            consentimiento: {
                required: true,
            },
        },
        messages: {
            nombre: {
                required: "Este campo es requerido",
                minlength: "Su nombre debe contener por lo menos 2 caracteres"
            },
            apellido: {
                required: "Este campo es requerido",
                minlength: "Su apellido debe contener por lo menos 2 caracteres"
            },
            email: {
                required: "Por favor ingrese un email válido",
            },
            telefono: {
                required: "Este campo es requerido",
                maxlength: "Su número de teléfono debe contener como máximo 15 caracteres",
                minlength: "Su número de teléfono debe contener por lo menos 8 caracteres"
            },
            motivo: {
                required: "Este campo es requerido",
            },
            comentario: {
                required: "Este campo es requerido",
            },
            politica: {
                required: "Este campo es requerido",
            },
            consentimiento: {
                required: "Este campo es requerido",
            },
        },
        submitHandler: function(form) {
            var recaptchaResponse = grecaptcha.getResponse();

            if (recaptchaResponse.length === 0) {
                $("#msjrobot").text("Por favor, verifica que no eres un robot.").show().delay(5000).fadeOut();
                return false; // Prevenir el envío si el reCAPTCHA no fue validado
            }

            $.ajax({
                url: '/ajax-contacto',
                type: 'POST',
                data: $(form).serialize() + "&grecaptcharesponse=" + recaptchaResponse,
                success: function(response) {
                    if (response && response.status === 'ok') {
                        $("#msjok").text(response.msg).show().delay(5000).fadeOut();
                        setTimeout(function() {
                            form.reset();
                            grecaptcha.reset();
                        }, 5000);
                    } else {
                        $("#msjrobot").text(response.msg).show().delay(5000).fadeOut();
                    }
                },
                error: function(xhr) {
                    $("#msjrobot").text(xhr.responseJSON?.msg || "Hubo un error al enviar el formulario.").show().delay(5000).fadeOut();
                }
            });
        }
    });
});
