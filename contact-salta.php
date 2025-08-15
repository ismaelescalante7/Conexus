<div class="row">
    <div class="col-md-6">
        <div class="contact-info">
            <div class="contact-item">
                <i class="flaticon-address"></i>
                <div class="contact-text">
                    <h2>Domicilio</h2>
                    <p>Catamarca 950, Salta Capital, Argentina</p>
                </div>
            </div>
            <div class="contact-item">
                <i class="flaticon-call"></i>
                <div class="contact-text">
                    <h2>Telefono/Celular</h2>
                    <p>+549 387 4238953</p>
                    <p>+549 387 4232173</p>
                </div>
            </div>
            <div class="contact-item">
                <i class="flaticon-send-mail"></i>
                <div class="contact-text">
                    <h2>Email</h2>
                    <p>gerconexos.salta@gmail.com</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="contact-form">
            <div id="success"></div>
            <form name="sentMessage" id="contactForm" novalidate="novalidate">
                <div class="control-group">
                    <input type="text" class="form-control" id="name" placeholder="Ingrese nombre" required="required" data-validation-required-message="Por favor ingrese su nombre" />
                    <p class="help-block text-danger"></p>
                </div>
                <div class="control-group">
                    <input type="email" class="form-control" id="email" placeholder="Ingrese email" required="required" data-validation-required-message="Por favor ingrese su email" />
                    <p class="help-block text-danger"></p>
                </div>
                <div class="control-group">
                    <input type="text" class="form-control" id="subject" placeholder="Asunto" required="required" data-validation-required-message="Por favor ingrese el asunto" />
                    <p class="help-block text-danger"></p>
                </div>
                <div class="control-group">
                    <textarea class="form-control" id="message" placeholder="Mensaje" required="required" data-validation-required-message="Por favor ingrese el mensaje"></textarea>
                    <p class="help-block text-danger"></p>
                </div>
                <div>
                    <button class="btn animated fadeInUp" type="submit" id="sendMessageButton">Enviar mensaje</button>
                </div>
            </form>
        </div>
    </div>
</div>