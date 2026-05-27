/* Hero slider */
jQuery(function ($) {
    $('.js-hero-text').slick({
        arrows: false,
        dots: true,
        fade: true,
        asNavFor: '.js-hero-image'
    });

    $('.js-hero-image').slick({
        arrows: false,
        dots: false,
        fade: true,
        asNavFor: '.js-hero-text'
    });
});

jQuery(function ($) {
    $('.js-team').slick({
        dots: true,
        arrows: true,
        infinite: true,
    });
})

/* Menu burger */
const burger = document.getElementById('burgerBtn');
const menu = document.getElementById('primaryMenu');

burger.addEventListener('click', () => {
    menu.classList.toggle('is-open');
    burger.classList.toggle('is-active');
});
window.addEventListener('scroll', () => {
    menu.classList.remove('is-open');
});


document.addEventListener('DOMContentLoaded', function () {

    /* Sticky header */
    const header = document.querySelector('.header-sticky');

    function scrollHead() {
        if (window.scrollY > 10) {
            header.classList.add('is-scrolled');
        } else {
            header.classList.remove('is-scrolled');
        }
    }

    if (header) {
        window.addEventListener('scroll', function () {
            scrollHead();
        });
        scrollHead();
    }

    /* Modal helpers */
    function openModal(target) {
        target?.classList.add('is-open');
        document.body.style.overflow = 'hidden';
    }

    function closeModal(target) {
        target?.classList.remove('is-open');
        document.body.style.overflow = '';
    }

    /* Callback modal */
    const openBtn = document.querySelector('.js-open-callback');
    const callbackModal = document.getElementById('callbackModal');

    if (openBtn && callbackModal) {

        openBtn.addEventListener('click', e => {
            e.preventDefault();
            openModal(callbackModal);
        });

        callbackModal.querySelector('.callback-modal__overlay')
            ?.addEventListener('click', () => {
                closeModal(callbackModal);
                const form = document.getElementById('gform_3');
                if (form) {
                    form.reset();
                }
            });

        callbackModal.querySelector('.callback-modal__close')
            ?.addEventListener('click', () => {
                closeModal(callbackModal);
                const form = document.getElementById('gform_3');
                if (form) {
                    form.reset();
                }
            });
    }

    if (window.gform) {
        gform.addFilter('gform_confirmation_anchor', function () {
            return false;
        });
    }

    /* Gravity Forms confirmation */
    if (window.jQuery) {

        jQuery(document).on('gform_confirmation_loaded', function (event, formId) {

            if (formId === 3) {

                const confirmationWrapper = document.getElementById('gform_confirmation_wrapper_3');

                if (!confirmationWrapper || !callbackModal) return;

                window.scrollTo({
                    top: window.scrollY,
                    behavior: 'instant'
                });

                callbackModal.classList.add('is-confirmation');

                if (!confirmationWrapper.querySelector('.callback-confirm-btn')) {

                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'callback-confirm-btn';
                    btn.textContent = 'Close';

                    confirmationWrapper.appendChild(btn);

                    btn.addEventListener('click', function () {
                        location.reload();
                    });
                }
            }

        });
    }

});


jQuery(document).ready(function($){

    $('.variations select').each(function(){

        var $select = $(this);
        var attributeName = $select.attr('name');
        var isColor = attributeName.includes('color');

        var $wrapper = $('<div class="custom-variation-options"></div>');
        $select.after($wrapper);

        $select.find('option').each(function(){

            var value = $(this).val();
            if (!value) return;

            var text = $(this).text();

            var $button = $('<div class="custom-variation-option"></div>');
            $button.attr('data-value', value);
            $button.text(text);

            if(isColor){
                $button.addClass('color');
                $button.css('background-color', value);
                $button.text('');
            }

            $wrapper.append($button);
        });

        $wrapper.on('click', '.custom-variation-option', function(){

            var value = $(this).data('value');

            $wrapper.find('.custom-variation-option').removeClass('active');
            $(this).addClass('active');

            $select.val(value).trigger('change');
        });

    });

});

jQuery('.refresh-btn').on('click', function(e){
    e.preventDefault();
    jQuery('.woocommerce-cart-form').submit();
});

jQuery(function($){
    $('form.checkout').on('checkout_error', function(){
        if (!$('input[name="billing_phone"]').val()) {
            $('#billing_phone_field').addClass('woocommerce-invalid');
        }
    });
});