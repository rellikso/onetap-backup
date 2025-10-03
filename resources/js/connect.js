$(document).ready(function () {
    $("body").removeClass("modal-open");

    function handleIntersection(entries, observer) {
        entries.forEach((entry) => {
            if (entry.isIntersecting && entry.intersectionRatio > 0) {
                $(entry.target).addClass("animated");
            } else {
                $(entry.target).removeClass("animated");
            }
        });
    }

    const observer = new IntersectionObserver(handleIntersection);

    toggleObserver();

    $(window).on("resize", function () {
        toggleObserver();
    });

    function toggleObserver() {
        if ($(window).width() > 992) {
            $(".step__block").each((index, element) =>
                observer.observe(element)
            );
            $(".results").each((index, element) => observer.observe(element));
        } else {
            $(".step__block").each((index, element) =>
                observer.unobserve(element)
            );
            $(".results").each((index, element) => observer.unobserve(element));
        }
    }

    function checkInput() {
        var wrapper = $(this).parent();
        if ($(this).val().trim() !== "") {
            wrapper.addClass("input__full");
        } else {
            wrapper.removeClass("input__full");
        }
    }
    $(".feedback__form-wrapper input").on("input change", function () {
        checkInput.call(this);
    });
    $(".feedback__form-wrapper textarea").on("input", function () {
        checkInput.call(this);
    });
    $(".payment__form-wrapper input").on("input change", function () {
        checkInput.call(this);
    });
    $(".settings__main-form__wrapper input").on("input change", function () {
        checkInput.call(this);
    });
    $(".settings__password-form__wrapper input").on(
        "input change",
        function () {
            checkInput.call(this);
        }
    );
    $(".create__domain-group input").on("input change", function () {
        checkInput.call(this);
    });

    $(
        ".feedback__form-wrapper input," +
            ".beta-test__form-wrapper input," +
            ".feedback__form-wrapper textarea," +
            ".beta-test__form-wrapper textarea," +
            ".payment__form-wrapper input," +
            ".settings__main-form__wrapper input," +
            ".settings__password-form__wrapper input," +
            ".create__domain-group input"
    ).on("input change", function () {
        checkInput.call(this);
    });

    $(".show__form").on("click", function (e) {
        e.preventDefault();
        $("#feedback").fadeIn(300).css("display", "flex");
        $("body").addClass("modal-open");
    });

    $(".show__login-popup-form").removeAttr("style");
    $(".show__login-popup-form").on("click", function (e) {
        e.preventDefault();

        if ($(this).data("tariff_id")) {
            $(".login-popup__form").append(
                '<input type="hidden" name="tariff_id" value="' +
                    $(this).data("tariff_id") +
                    '" />'
            );
        }

        $("#login-popup").fadeIn(300).css("display", "flex");
        $("body").addClass("test");
    });

    $(".login-popup__close").on("click", function () {
        $("#login-popup").fadeOut(300);

        $("body").removeClass("modal-open");
    });

    $(".feedback__close").on("click", function () {
        $("#feedback").fadeOut(300);
        // if (
        //     $('.presentation__wrapper').css('display') === 'none' ||
        //     $('.create__settings').length
        // ) {
        //     $('body').removeClass('modal-open');
        // }
        $("body").removeClass("modal-open");
    });

    $(".beta-test__close").on("click", function () {
        $("#beta-test").fadeOut(300);
        if (
            $(".presentation__wrapper").css("display") === "none" ||
            $(".create__settings").length
        ) {
            $("body").removeClass("modal-open");
        }
    });

    $(".features__block-list__item").on("click", function () {
        var currentIndex = $(this).index();
        var previewImages = $(".features__block-preview__item");
        var currentImage = previewImages.eq(currentIndex);

        if (!currentImage.is(":visible")) {
            previewImages
                .hide()
                .eq(currentIndex)
                .fadeIn()
                .css("display", "block");
        }
    });

    $(".templates__list-item").first().addClass("active");

    $(".templates__list-item").on("click", function () {
        var currentIndex = $(this).index();
        var previewImages = $(".templates__content-item");
        var currentImage = previewImages.eq(currentIndex);
        $(".templates__list-item").removeClass("active");
        $(this).addClass("active");

        if (!currentImage.is(":visible")) {
            previewImages
                .hide()
                .eq(currentIndex)
                .fadeIn()
                .css("display", "block");
        }
    });

    function checkHeight() {
        var headers = $(".faq__accordion-header");
        var maxHeight = 0;
        headers.each(function () {
            var height = $(this).height();
            if (height > maxHeight) {
                maxHeight = height;
            }
        });
        headers.height(maxHeight);
    }
    checkHeight();
    $(window).on("resize", function () {
        if ($(window).width() > 992) {
            checkHeight();
        } else {
            $(".faq__accordion-header").height("auto");
        }
    });

    $(".faq__accordion-header").click(function () {
        var accordionItem = $(this).closest(".faq__accordion-item");
        var accordionContent = accordionItem.find(".faq__accordion-content");
        var arrow = $(this).find(".faq__accordion-arrow");

        // $('.faq__accordion-item').not(accordionItem).find('.faq__accordion-content').slideUp(300);
        // $('.faq__accordion-item').not(accordionItem).find('.faq__accordion-arrow').removeClass('rotate180');

        accordionContent.slideToggle(300);

        arrow.toggleClass("rotate180");
    });

    let wow = new WOW({
        offset: 100,
    });
    wow.init();

    $(".burger__open").on("click", function () {
        $(".burger").addClass("active").css("display", "flex");
        $("body").css("overflow", "hidden");
    });
    $(".burger__close").on("click", function () {
        $(".burger").removeClass("active");
        $("body").css("overflow", "");
    });

    $(".tariffs__block-more").click(function () {
        var accordionItem = $(this).closest(".tariffs__block-item");
        var accordionContent = accordionItem.find(".tariffs__block-list");
        var arrow = $(this).find(".tariffs__block-arrow");

        $(".tariffs__block-item")
            .not(accordionItem)
            .find(".tariffs__block-list")
            .slideUp(300);
        $(".tariffs__block-item")
            .not(accordionItem)
            .find(".tariffs__block-arrow")
            .removeClass("rotate180");

        accordionContent.slideToggle(300);
        arrow.toggleClass("rotate180");
    });

    /*
    $('.header__links').each(function () {
        var links = $(this).find('.header__links-item a');
        links.eq(1).removeAttr('href');
        links.on('click', function (event) {
            var index = $(this).parent().index();
            if (index === 1) {
                event.preventDefault();
                $('#beta-test').fadeIn(300).css('display', 'flex');
                $('body').addClass('modal-open');
            } else {
                $('.presentation__wrapper').hide();
                $('body').removeClass('modal-open');
                $('.burger').removeClass('active');
            }
        });
    });
    */

    $("#main-logout-link").removeAttr("style");
    $("#main-logout-link").on("click", function (e) {
        e.preventDefault();

        $("#main-logout-form").submit();
    });

    var observer1 = new IntersectionObserver(
        function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    $(".presentation__wrapper").hide();
                    $("body").removeClass("modal-open");
                    $(".header").addClass("active");
                }
            });
        },
        {
            rootMargin: "-100px",
        }
    );
    var contentElement = $(".content")[0];
    if (contentElement) {
        observer1.observe(contentElement);
    }

    $.fn.setCursorPosition = function (pos) {
        if ($(this).get(0).setSelectionRange) {
            $(this).get(0).setSelectionRange(pos, pos);
        } else if ($(this).get(0).createTextRange) {
            var range = $(this).get(0).createTextRange();
            range.collapse(true);
            range.moveEnd("character", pos);
            range.moveStart("character", pos);
            range.select();
        }
    };

    $(".login-popup__form").on("submit", function (e) {
        if ($("#login-password-wrapper").css("display") == "none") {
            e.preventDefault();

            let $form = $(this);
            $form.find(".error").addClass("hidden");

            let phone = $form.find("#login-phone").val().trim();
            let error = false;
            if (!phone) {
                error = true;
                $form.find(".error-phone").removeClass("hidden");
            }
            if (error) return;

            $form.find(".error-phone").addClass("hidden");
            $form.find(".error-wrong_data").addClass("hidden");
            $form.find(".error-expired_data").addClass("hidden");

            let data = {
                phone: phone,
            };

            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $("meta[name=csrf-token]").attr("content"),
                },
            });

            $.ajax({
                type: "POST",
                url: "/api/checklogin",
                data: data,
                success: function (response) {
                    if (
                        response &&
                        (response.success ||
                            response.info === "Режим тестування надсилання")
                    ) {
                        $("#login-password-wrapper").show(300);
                        console.log(response);
                    }
                },
                error: function (jqXHR, exception) {
                    // console.log(jqXHR);
                    // console.log(exception);
                },
            });
        }
    });

    $("#feedback-form-phone, #login-phone, #settings-phone, #input-tel")
        .click(function () {
            $(this).setCursorPosition(6);
        })
        .mask("+38 (099) 999 99 99");

    $(".presentation__skip").on("click", function () {
        observer1.unobserve(contentElement);
        $(".presentation__wrapper").slideUp(800);
        $(".presentation").fadeOut(600);
        $(this).fadeOut(100);
        $("body").removeClass("modal-open");
        if (!$(".header").hasClass("active")) {
            $(".header").addClass("active");
        }
    });

    $("#feedback")
        .find("input,textarea")
        .on("input keypress", function (e) {
            let $form = $(this).closest("form");
            if ($form.length) {
                $form.find(".error").addClass("hidden");
            }
        });

    $("#feedback-form").on("submit", function (e) {
        e.preventDefault();

        let $form = $(this);
        $form.find(".error").addClass("hidden");

        let name = $form.find("#feedback-form-name").val().trim();
        let phone = $form.find("#feedback-form-phone").val().trim();
        //let site_industry_id = $form.find("#feedback-form-site_industry_id").val().trim();
        let message = $form.find("#feedback-form-message").val().trim();
        let error = false;
        if (!name) {
            error = true;
            $form.find(".error-name").removeClass("hidden");
        }
        if (!phone) {
            error = true;
            $form.find(".error-phone").removeClass("hidden");
        }
        /*
        if (!site_industry_id) {
            error = true;
            $form.find(".error-site_industry").removeClass("hidden");
        }
        */
        if (!message) {
            error = true;
            $form.find(".error-message").removeClass("hidden");
        }
        if (error) return;

        if (/<[a-z][\s\S]*>/i.test(message)) {
            alert(hacker_alert);
            return;
        }

        let data = {
            name: name,
            phone: phone,
            message: message,
        };

        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $("meta[name=csrf-token]").attr("content"),
            },
        });

        $.ajax({
            type: "POST",
            url: "/preorder-create",
            // site_industry_id: site_industry_id,
            data: data,
            success: function (response) {
                if (
                    response &&
                    typeof response["status"] !== "undefined" &&
                    response["status"] == "success"
                ) {
                    $form.find(".form-message").removeClass("hidden");
                    setTimeout(function () {
                        $form.find(".form-message, .error").addClass("hidden");
                        $(".feedback__close").trigger("click");
                        $form[0].reset();
                    }, 3000);
                } else if (response && Object.keys(response).length) {
                    for (var key in response) {
                        if (response.hasOwnProperty(key)) {
                            if ($form.find("#" + key).length) {
                                $form.find("#" + key).next(".error").length &&
                                    $form
                                        .find("#" + key)
                                        .next(".error")
                                        .removeClass("hidden");
                            }
                        }
                    }
                }
            },
            error: function (jqXHR, exception) {
                // console.log(jqXHR);
                // console.log(exception);
            },
        });
    });

    $(".projects__tabs-item").first().addClass("active");

    $(".projects__tabs-item").on("click", function () {
        var currentIndex = $(this).index();
        var allBlocks = $(".projects__content-item");
        var currentBlock = allBlocks.eq(currentIndex);
        $(".projects__tabs-item").removeClass("active");
        $(this).addClass("active");

        if (!currentBlock.is(":visible")) {
            allBlocks.hide().eq(currentIndex).fadeIn();
        }
    });

    $(".profile__open").on("click", function () {
        $(".profile__nav").addClass("active");
        $("body").addClass("modal-open");
    });
    $(".profile__nav-close").on("click", function () {
        $(".profile__nav").removeClass("active");
        $("body").removeClass("modal-open");
    });

    var ccNumberPattern = /^\d{0,16}$/g,
        ccNumberSeparator = " ",
        ccNumberInputOldValue,
        ccNumberInputOldCursor,
        ccExpiryPattern = /^\d{0,4}$/g,
        ccExpirySeparator = "/",
        ccExpiryInputOldValue,
        ccExpiryInputOldCursor,
        mask = function (value, limit, separator) {
            var output = [];
            for (let i = 0; i < value.length; i++) {
                if (i !== 0 && i % limit === 0) {
                    output.push(separator);
                }
                output.push(value[i]);
            }
            return output.join("");
        },
        unmask = function (value) {
            return value.replace(/[^\d]/g, "");
        },
        checkSeparator = function (position, interval) {
            return Math.floor(position / (interval + 1));
        },
        highlightCC = function (ccValue) {
            var ccCardType = "",
                ccCardTypePatterns = {
                    amex: /^3/,
                    visa: /^4/,
                    mastercard: /^5/,
                    disc: /^6/,
                    generic: /(^1|^2|^7|^8|^9|^0)/,
                };

            for (var cardType in ccCardTypePatterns) {
                if (ccCardTypePatterns[cardType].test(ccValue)) {
                    ccCardType = cardType;
                    break;
                }
            }
        };

    $(".payment__form-wrapper input").on("keydown", function (e) {
        var el = $(e.target);
        ccNumberInputOldValue = el.val();
        ccNumberInputOldCursor = el.prop("selectionEnd");
    });

    $(".payment__form-wrapper input").on("input", function (e) {
        var el = $(e.target),
            newValue = unmask(el.val()),
            newCursorPosition;

        if (newValue.match(ccNumberPattern)) {
            newValue = mask(newValue, 4, ccNumberSeparator);

            newCursorPosition =
                ccNumberInputOldCursor -
                checkSeparator(ccNumberInputOldCursor, 4) +
                checkSeparator(
                    ccNumberInputOldCursor +
                        (newValue.length - ccNumberInputOldValue.length),
                    4
                ) +
                (unmask(newValue).length -
                    unmask(ccNumberInputOldValue).length);

            el.val(newValue !== "" ? newValue : "");
        } else {
            el.val(ccNumberInputOldValue);
            newCursorPosition = ccNumberInputOldCursor;
        }

        el.prop("selectionStart", newCursorPosition);
        el.prop("selectionEnd", newCursorPosition);

        highlightCC(el.val());
    });

    $("#card-validity").on("keydown", function (e) {
        var el = $(e.target);
        ccExpiryInputOldValue = el.val();
        ccExpiryInputOldCursor = el.prop("selectionEnd");
    });

    $("#card-validity").on("input", function (e) {
        var el = $(e.target),
            newValue = unmask(el.val());

        if (newValue.match(ccExpiryPattern)) {
            newValue = mask(newValue, 2, ccExpirySeparator);
            el.val(newValue);
        } else {
            el.val(ccExpiryInputOldValue);
        }
    });

    $("#card-cvv").on("input", function (e) {
        var el = $(e.target),
            newValue = unmask(el.val());

        if (!newValue.match(/^\d{0,3}$/g)) {
            el.val(newValue.slice(0, 3));
        }
    });

    function handleScroll(container) {
        var isMouseDown = false;
        var startX, scrollLeft;

        container.on("mousedown", function (e) {
            isMouseDown = true;
            startX = e.pageX - container.offset().left;
            scrollLeft = container.scrollLeft();
        });

        container.on("mouseleave", function () {
            isMouseDown = false;
        });

        container.on("mouseup", function () {
            isMouseDown = false;
        });

        container.on("mousemove", function (e) {
            if (!isMouseDown) return;
            e.preventDefault();
            var x = e.pageX - container.offset().left;
            var walk = x - startX;
            container.scrollLeft(scrollLeft - walk);
        });
    }

    var scrollContainer1 = $(".payment__history-table__overlay");
    handleScroll(scrollContainer1);

    $(".beta-test__form-wrapper.select input").click(function () {
        var list = $(this).parent().find(".beta-test__form-wrapper__list");
        list.slideDown().css("display", "flex");
    });

    $(".feedback__form-wrapper.select input").click(function () {
        var list = $(this).parent().find(".feedback__form-wrapper__list");
        list.slideDown().css("display", "flex");
    });

    $(".beta-test__form-wrapper__list li").click(function (e) {
        e.preventDefault();
        var value = $(this).text().trim();
        var siteIndustryId = $(this).data("id");
        var inputElement = $("#theme");
        inputElement.val(value);
        var siteIndustryInputElement = $("#site_industry_id");
        siteIndustryInputElement.val(siteIndustryId);
        $(".beta-test__form-wrapper__list").slideUp();
        $(".beta-test__form-wrapper__list li").removeClass("active");
        $(this).addClass("active");
        checkInput.call(inputElement);
    });

    $(".feedback__form-wrapper__list li").click(function (e) {
        e.preventDefault();
        var value = $(this).text().trim();
        var siteIndustryId = $(this).data("id");
        var inputElement = $("#theme");
        inputElement.val(value);
        var siteIndustryInputElement = $("#site_industry_id");
        siteIndustryInputElement.val(siteIndustryId);
        $(".feedback__form-wrapper__list").slideUp();
        $(".feedback__form-wrapper__list li").removeClass("active");
        $(this).addClass("active");
        checkInput.call(inputElement);
    });

    $(document).click(function (e) {
        if (
            !$(".beta-test__form-wrapper.select").is(e.target) &&
            $(".beta-test__form-wrapper.select").has(e.target).length === 0
        ) {
            var list = $(".beta-test__form-wrapper.select").find(
                ".beta-test__form-wrapper__list:visible"
            );
            list.slideUp();
        }

        if (
            !$(".feedback__form-wrapper.select").is(e.target) &&
            $(".feedback__form-wrapper.select").has(e.target).length === 0
        ) {
            var list = $(".feedback__form-wrapper.select").find(
                ".feedback__form-wrapper__list:visible"
            );
            list.slideUp();
        }
    });

    $(".payment__cards-add").on("click", function () {
        $("#payment__new").fadeIn(300).css("display", "flex");
        $("body").addClass("modal-open");
    });
    $(".payment__new-close").on("click", function () {
        $("#payment__new").fadeOut(300);
        $("body").removeClass("modal-open");
    });

    $(".services__tabs-item").first().addClass("active");
    $(".services__content").first().css("display", "grid");

    $(".services__tabs-item").on("click", function () {
        var currentIndex = $(this).index();
        var allBlocks = $(".services__content");
        var currentBlock = allBlocks.eq(currentIndex);
        $(".services__tabs-item").removeClass("active");
        $(this).addClass("active");

        if (!currentBlock.is(":visible")) {
            allBlocks.hide().eq(currentIndex).fadeIn().css("display", "grid");
        }
    });

    function checkHeightSupport() {
        var headers = $(".support__faq-header");
        var maxHeight = 0;
        headers.each(function () {
            var height = $(this).height();
            if (height > maxHeight) {
                maxHeight = height;
            }
        });
        headers.height(maxHeight);
    }
    checkHeightSupport();
    $(window).on("resize", function () {
        if ($(window).width() > 992) {
            checkHeightSupport();
        } else {
            $(".support__faq-header").height("auto");
        }
    });

    $(".support__faq-header").click(function () {
        var accordionItem = $(this).closest(".support__faq-item");
        var accordionContent = accordionItem.find(".support__faq-content");
        var arrow = $(this).find(".support__faq-arrow");

        accordionContent.slideToggle(300);
        arrow.toggleClass("rotate270");
    });

    $(".settings__password-form__open").on("click", function () {
        var wrapper = $(this).closest(".settings__password-form__wrapper");
        var passwordField = wrapper.find("input[type=password]");
        var closeButton = wrapper.find(".settings__password-form__close");

        if (passwordField.length) {
            passwordField.attr("type", "text");
            $(this).hide();
            closeButton.show();
        }
    });

    $(".settings__password-form__close").on("click", function () {
        var wrapper = $(this).closest(".settings__password-form__wrapper");
        var passwordField = wrapper.find("input[type=text]");
        var openButton = wrapper.find(".settings__password-form__open");

        if (passwordField.length) {
            passwordField.attr("type", "password");
            $(this).hide();
            openButton.show();
        }
    });

    $(".create__services-item").on("click", function () {
        $(".create__services-item").removeClass("active");
        $(this).addClass("active");
    });

    $(".create__payment-item").on("click", function () {
        $(".create__payment-item").removeClass("active");
        $(this).addClass("active");
    });
    $(".create__cards-choice__item").on("click", function () {
        $(".create__cards-choice__item").removeClass("active");
        $(this).addClass("active");
    });
    $(".create__domain-item").on("click", function () {
        $(".create__domain-item").removeClass("active");
        $(".create__domain-item").not(this).find("input").val("");
        $(".create__domain-item")
            .not(this)
            .find(".create__domain-group")
            .removeClass("input__full");
        $(this).addClass("active");
    });

    $(".create__additional-add").on("click", function () {
        $(this).hide();
        $(this)
            .parent()
            .find(".create__additional-delete")
            .css("display", "flex");
    });
    $(".create__additional-delete").on("click", function () {
        $(this).hide();
        $(this).parent().find(".create__additional-add").css("display", "flex");
    });

    $(`[data-next-step^=3]`).on("click", function (e) {
        e.preventDefault();

        $("#tariff_id").val($(this).data("tariff_id"));
        $("#service_id").val($(this).data("tariff_service_id"));

        let nextStep = $(this).data("next-step");
        $(`[data-step=1]`).hide();
        $(`[data-step='${nextStep}']`).show();
    });

    $(`[data-back-step=1]`).on("click", function (e) {
        e.preventDefault();

        $(`[data-step^=3]`).hide();
        $(`[data-step=1]`).show();
    });

    /*$('.create__services-item').on('click', function (e) {
        e.preventDefault();

        $('#service_id').val($(this).data('service_id'));

        let slug = $(this).data('service-slug');
        let nextButton = $('.create__services').find(
            'button.create__services-button'
        );
        let nextStep = "";

        if (slug.indexOf('site') >= 0 || slug.indexOf('sait') >= 0) {
            nextStep = '3a';
        } else {
            nextStep = '3b';
        }

        nextButton.data('next-step', nextStep);
    });

    $('.create__services button').on('click', function () {
        if ($('#service_id').val()) {
            let nextStep = $(this).data('next-step');

            $(`[data-step=2]`).hide();
            $(`[data-step='${nextStep}']`).show();
        } else {
            alert(chooseServiceAlert);
            return false;
        }
    });

    $(`[data-back-step=2]`).on('click', function (e) {
        e.preventDefault();

        $(`[data-step^=3]`).hide();
        $(`[data-step=2]`).show();
    });*/

    $("button.create__design-button").on("click", function (e) {
        e.preventDefault();

        $("#industry_id").val($(this).data("industry_id"));

        let backStep = $(this).closest(".create__design").data("step");

        $(
            "div.create__domain > div.create__step > button.create__step-return"
        ).data("back-step", backStep);
        $(`[data-step^=3]`).hide();
        $(`[data-step=4]`).show();
    });

    $("div.create__domain > div.create__step > button.create__step-return").on(
        "click",
        function (e) {
            e.preventDefault();

            let backStep = $(this).data("back-step");
            console.log("click", backStep);

            $(`[data-step=4]`).hide();
            $(`[data-step='${backStep}']`).show();
        }
    );

    $(".create__domain-button").on("click", function (e) {
        e.preventDefault();

        var freeDomainValue = $("#freedomain").val();
        var customDomainValue = $("#customdomain").val();
        var validDomainPattern = /^(([-\w]+(\.[-\w]+)?(\.[a-zA-Z]{2,}))+)$/i;
        if (freeDomainValue === "" && customDomainValue === "") {
            $("#step4-title").css("display", "none");
            $(".create__error-block").css("display", "block");
            $(".create__domain-item").addClass("input-error");
        } else if (
            freeDomainValue !== "" &&
            !validDomainPattern.test(freeDomainValue)
        ) {
            $("#freedomain-block").addClass("input-error");
            $("#freedomain").addClass("input-error");
            console.log("test 1");
        } else if (
            customDomainValue !== "" &&
            !validDomainPattern.test(customDomainValue)
        ) {
            $("#customdomain-block").addClass("input-error");
            $("#customdomain").addClass("input-error");
            console.log("test 2");
        } else {
            $("#step4-title").css("display", "block");
            $(".create__error-block").css("display", "none");
            $(".create__domain-item").removeClass("input-error");
            $("#freedomain").removeClass("input-error");
            $(`[data-step=4]`).hide();
            $(`[data-step=5a]`).show();
        }
        let formData = new FormData($("#creation_form")[0]);

        $.ajax({
            type: "POST",
            url: "/api/getorderinfo",
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $("#pre-order-data-container").html(response.html);
                $("#order_total").html(response.total);
            },
            error: function (jqXHR, exception) {
                // console.log(jqXHR);
                // console.log(exception);
            },
        });
    });

    $(`[data-back-step=4]`).on("click", function (e) {
        e.preventDefault();
        $(`[data-step=5a]`).hide();
        $(`[data-step=4]`).show();
    });

    $(`[data-back-step=5a]`).on("click", function (e) {
        e.preventDefault();
        $(`[data-step=5b]`).hide();
        $(`[data-step=5a]`).show();
    });

    $(".create__payment-button").on("click", function (e) {
        if ($("#IBAN").is(":checked")) {
            $("#creation_form").submit();
        } else if ($("#VISA").is(":checked")) {
            e.preventDefault();
            $(`[data-step=5a]`).hide();
            $(`[data-step=5b]`).show();
        }
    });

    $("form[id^=main_card_form_] input[type=radio][name=main]").on(
        "change",
        function () {
            let id = $(this)
                .parents("form[id^=main_card_form_]")
                .find("input[type=hidden][name=id]")
                .val();
            $("form#main_card_form_" + id).submit();
        }
    );

    $("form[id^=delete_card_form_]").on("submit", function (e) {
        if (confirm(deleteCardQuestion)) {
            return true;
        } else {
            return false;
        }
    });

    $(
        "#creation_form .create__cards #card_number, #creation_form .create__cards #card_validity, #creation_form .create__cards #card_cvv"
    ).on("keyup", function () {
        $("input[type=radio][name=card_id]").prop("checked", false);
        $(".create__cards-choice__item").removeClass("active");
    });
});
$(document).on("click", function (e) {
    const $dropdown = $(".dropdown-lang");
    const $currentLang = $(".current-lang");

    // Проверяем, что клик был вне dropdown или current-lang
    if (
        !$dropdown.is(e.target) &&
        $dropdown.has(e.target).length === 0 &&
        !$currentLang.is(e.target) &&
        $currentLang.has(e.target).length === 0
    ) {
        $dropdown.hide(); // Закрываем dropdown
        $(".header__group-lang .arrow-flag").removeClass("rotate");
    }
});

$(".current-lang, .arrow-flag").on("click", function (e) {
    e.stopPropagation(); // Останавливаем всплытие события
    $(this).parents(".header__group-lang").find(".dropdown-lang").toggle();
    $(".header__group-lang .arrow-flag").toggleClass("rotate");
});
$("#our-products-open").on("click", function () {
    $("#backdrop-blocks-burger").css("right", "0");
});

$("#our-products-close").on("click", function () {
    $("#backdrop-blocks-burger").css("right", "-130%");
});

function setRealViewportHeight() {
    const vh = window.innerHeight * 0.01;
    document.documentElement.style.setProperty("--vh", `${vh}px`);
}

window.addEventListener("resize", setRealViewportHeight);
window.addEventListener("DOMContentLoaded", setRealViewportHeight);

$(function () {
    if ($(window).width() > 1280) {
        $(".tarrif-right").on("mouseenter", function () {
            const $leftBlock = $(".tarrif_left");

            const blockListHTML = $(this).find(".tariffs__block-list").html();
            const titleText = $(this).find(".tarrif-right-info-title").text();

            $leftBlock.find("#tariffs__block-title-static").text(titleText);
            $leftBlock.find(".tariffs__block-list").html(blockListHTML);

            $(".tarrif-right.hovered").not(this).removeClass("hovered");
            $(this).addClass("hovered");
        });
    }
});

document.addEventListener("DOMContentLoaded", function () {
    const sliders = document.querySelectorAll(".templates__content-item");

    sliders.forEach((slider, index) => {
        const wrapper = slider.querySelector(
            ".templates__content-images__wrapper"
        );
        const btnNext = slider.querySelector(".templates-arrow-right");
        const btnPrev = slider.querySelector(".templates-arrow-left");

        if (!wrapper) {
            return;
        }

        function alignToNearest() {
            if (window.innerWidth > 580) return;

            const item = wrapper.querySelector(
                ".templates__content-images__item"
            );
            if (!item) return;

            const scrollStep = item.offsetWidth + 30;
            const scrollLeft = wrapper.scrollLeft;
            const maxScrollLeft = wrapper.scrollWidth - wrapper.clientWidth;

            let indexNearest = Math.round(scrollLeft / scrollStep);
            let scrollTo = indexNearest * scrollStep;

            if (scrollTo > maxScrollLeft - scrollStep / 2) {
                scrollTo = maxScrollLeft;
            }

            wrapper.scrollTo({ left: scrollTo, behavior: "smooth" });
        }

        wrapper.addEventListener("scroll", () => {
            clearTimeout(wrapper._scrollTimeout);
            wrapper._scrollTimeout = setTimeout(alignToNearest, 150);
        });

        if (btnNext) {
            btnNext.addEventListener("click", () => {
                const item = wrapper.querySelector(
                    ".templates__content-images__item"
                );
                if (!item) return;

                const scrollStep = item.offsetWidth + 20;
                wrapper.scrollLeft += scrollStep;
                setTimeout(alignToNearest, 500);
            });
        }

        if (btnPrev) {
            btnPrev.addEventListener("click", () => {
                const item = wrapper.querySelector(
                    ".templates__content-images__item"
                );
                if (!item) return;

                const scrollStep = item.offsetWidth + 20;
                wrapper.scrollLeft -= scrollStep;
                setTimeout(alignToNearest, 500);
            });
        }
    });
});

function setLine() {
    $(".roadmap__item-wrapper").each(function (index) {
        if ($(window).width() > 1250) {
            if ((index + 1) % 3 === 0) {
                $(
                    "<div class='roadmap__item-vertical-line'></div>"
                ).insertAfter($(this));
            }
        } else {
            if ((index + 1) % 2 === 0) {
                $(
                    "<div class='roadmap__item-vertical-line'></div>"
                ).insertAfter($(this));
            }
        }
    });
}

setLine();
$(window).on("resize", function () {
    $(".roadmap__item-vertical-line").remove();
    setLine();
});

// $(document).ready(function () {
//     $('form[name="popup-auth-form"]').on('submit', function (e) {
//         let hasError = false;

//         $(this).find('.popup-auth-inputs-group').each(function () {
//             const $input = $(this).find('input');
//             if ($input.val().trim() === '') {
//                 $(this).addClass('error');
//                 hasError = true;
//             }
//         });

//         if (hasError) {
//             e.preventDefault(); // остановить отправку формы
//         }
//     });

//     // Удаляем класс .error при вводе
//     $('.popup-auth-inputs-group input').on('input', function () {
//         if ($(this).val().trim() !== '') {
//             $(this).closest('.popup-auth-inputs-group').removeClass('error');
//         }
//     });
// });
