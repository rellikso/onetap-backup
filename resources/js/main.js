import eve from "../../vendor/tcg/voyager/publishable/assets/js/ace/libs/ace.js";

$(document).ready(function () {
    if (window.location.hash !== "" && $(window).scrollTop() > 0) {
        $(".presentation__wrapper").hide();
        $("body").removeClass("modal-open");
        $(".burger").removeClass("active");
    }

    $(window).on("wheel", function (event) {
        var presentation = $(".presentation");
        var deltaY = event.originalEvent.deltaY;
        if (deltaY > 0 && presentation.css("display") === "block") {
            presentation.addClass("hide-cube");
            setTimeout(function () {
                presentation.addClass("move-text");
                setTimeout(function () {
                    $(".presentation__content-text").slideUp(500);
                    setTimeout(() => {
                        presentation.addClass("hide-bg");
                        $(".header").addClass("active");
                        setTimeout(function () {
                            presentation.addClass("show-skip");
                            setTimeout(function () {
                                $(".presentation__image-add").css(
                                    "display",
                                    "flex"
                                );
                                presentation.addClass("move-add-image");
                                setTimeout(function () {
                                    presentation.addClass("move-new-text");
                                    setTimeout(function () {
                                        presentation.addClass("move-old-text");
                                        setTimeout(function () {
                                            observer1.unobserve(contentElement);
                                            $(".presentation__wrapper").slideUp(
                                                800
                                            );
                                            presentation.fadeOut(600);
                                            $(".presentation__skip").fadeOut(
                                                100
                                            );
                                            setTimeout(function () {
                                                $("body").removeClass(
                                                    "modal-open"
                                                );
                                            }, 1000);
                                        }, 2400);
                                    }, 1400);
                                }, 1000);
                            }, 1000);
                        }, 500);
                    }, 500);
                }, 500);
            }, 1000);
        }
    });

    function handleIntersection(entries, observer) {
        entries.forEach((entry) => {
            if (entry.isIntersecting && entry.intersectionRatio > 0) {
                $(entry.target).addClass("animated");
                observer.unobserve(entry.target);
            }
        });
    }

    const observer = new IntersectionObserver(handleIntersection, {
        threshold: 0.1, // або навіть 0.01
        rootMargin: "0px 0px -100px 0px", // запуск анімації трохи раніше
    });

    toggleObserver();

    $(window).on("resize", function () {
        toggleObserver();
    });

    function toggleObserver() {
        $(".step__block").each((index, element) => {
            observer.observe(element);
        });
        $(".results").each((index, element) => {
            observer.observe(element);
        });
    }

    function checkInput() {
        var wrapper = $(this).parent();
        if ($(this).val().trim() !== "") {
            wrapper.addClass("input__full");
        } else {
            wrapper.removeClass("input__full");
        }
    }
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

    $(".show__form, .show__beta-test-form").on("click", function (e) {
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
        $("body").addClass("modal-open");
    });
    $("#login-password").on("input", function (e) {
        if (this.value.length > 4) {
            this.value = this.value.slice(0, 4);
        }
    });
    function countdown() {
        $(".resend-timer").show();
        $(".resend").hide();
        var seconds = 60;

        function tick() {
            var $counter = $("#counter");
            seconds--;
            $counter.text("0:" + (seconds < 10 ? "0" : "") + String(seconds));

            if (seconds > 0) {
                setTimeout(tick, 1000);
            } else {
                $(".resend-timer").hide();
                $(".resend").show();
                $counter.empty();
                $("#resendsms").removeAttr("disabled");
            }
        }

        tick();
    }
    $(".referal__button").on("click", function () {
        $("#payment-request").show();
    });

    $(".feedback__close").on("click", function () {
        $("#feedback").fadeOut(300);
        if (
            $(".presentation__wrapper").css("display") === "none" ||
            $(".create__settings").length
        ) {
            $("body").removeClass("modal-open");
        } else {
            $("body").removeClass("modal-open");
        }
    });
    $(".payment-request__close").on("click", function () {
        $("#payment-request").fadeOut(300);
        if (
            $(".presentation__wrapper").css("display") === "none" ||
            $(".create__settings").length
        ) {
            $("body").removeClass("modal-open");
        }
    });
    $(".payment-request-success__close").on("click", function () {
        $("#payment-request-success").fadeOut(300);
        if (
            $(".presentation__wrapper").css("display") === "none" ||
            $(".create__settings").length
        ) {
            $("body").removeClass("modal-open");
        }
    });
    $(".free-server__close").on("click", function () {
        $("#free-server").fadeOut(300);
        if (
            $(".presentation__wrapper").css("display") === "none" ||
            $(".create__settings").length
        ) {
            $("body").removeClass("modal-open");
        }
        $(".projects-empty-button").attr("disabled", true);
    });
    $(".delete-card__close").on("click", function () {
        $("#delete-card").fadeOut(300);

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

    $(".login-popup__close").on("click", function () {
        $("#login-popup").fadeOut(300, function () {
            if (
                $(".presentation__wrapper").is(":hidden") ||
                !$(".create__settings").length
            ) {
                $("body").removeClass("modal-open");
            }
        });
    });

    $(".exit-modal__close").on("click", function () {
        $("#exit-modal").fadeOut(300);
        $("body").removeClass("modal-open");
    });
    $(".save-pass-modal__close").on("click", function () {
        $("#save-pass-modal").fadeOut(300);
        $("body").removeClass("modal-open");
    });

    let currentMobileIndex = null;

    $(".features__block-list__item").on("click", function () {
        var $this = $(this);
        $(".features__block-list__item").removeClass("list-item-active");
        $this.addClass("list-item-active");

        var currentIndex = $(".features__block-list__item").index(this);
        var previewImages = $(".features__block-preview__item");
        var currentImage = previewImages.eq(currentIndex);

        if (window.innerWidth < 1280) {
            currentMobileIndex = currentIndex;

            var imgSrc = currentImage.find("img").attr("src") || "";
            if (!imgSrc) return;

            var isInTop = $this
                .closest(".features__block-list")
                .hasClass("top");

            var targetMobBlock = isInTop
                ? $(".features__block-img-mob").first()
                : $(".features__block-img-mob").last();

            targetMobBlock.html('<img src="' + imgSrc + '" alt="mobile-img">');
        } else {
            if (!currentImage.is(":visible")) {
                previewImages.hide().eq(currentIndex).css("display", "block");
            }
        }
    });

    function updateMobileImagesOnLoad() {
        if (window.innerWidth < 1280) {
            // Якщо вже є вибраний елемент — нічого не оновлюємо
            if (currentMobileIndex !== null) return;

            var topItem = $(
                ".features__block-list.top .features__block-list__item"
            ).eq(0);
            var bottomItem = $(
                ".features__block-list.bottom .features__block-list__item"
            ).eq(0);

            var topIndex = $(".features__block-list__item").index(topItem);
            var bottomIndex = $(".features__block-list__item").index(
                bottomItem
            );

            var topImgSrc =
                $(".features__block-preview__item")
                    .eq(topIndex)
                    .find("img")
                    .attr("src") || "";
            var bottomImgSrc =
                $(".features__block-preview__item")
                    .eq(bottomIndex)
                    .find("img")
                    .attr("src") || "";

            $(".features__block-img-mob")
                .first()
                .html('<img src="' + topImgSrc + '" alt="top-img">');
            $(".features__block-img-mob")
                .last()
                .html('<img src="' + bottomImgSrc + '" alt="bottom-img">');
        }
    }

    function updateDesktopImagesOnResize() {
        if (window.innerWidth >= 1280 && currentMobileIndex !== null) {
            var previewImages = $(".features__block-preview__item");
            previewImages.hide().eq(currentMobileIndex).css("display", "block");
        }
    }
    function initMobileFeaturesSlider() {
        const isDesktop = window.innerWidth >= 1280;

        if (isDesktop) {
            $(".features__block-list__item").removeClass("list-item-active");
            $(".features__block-list__item")
                .first()
                .addClass("list-item-active");
            return;
        }

        $(".features__block-info").each(function () {
            const block = $(this);
            let currentMobileIndex = 0;

            const previewImages = block.find(".features__block-preview__item");
            const listItems = block.find(".features__block-list__item");
            const imgMobContainer = block.find(".features__block-img-mob");

            function showMobileImage(index, scroll = true) {
                const total = previewImages.length;

                if (index < 0) index = total - 1;
                if (index >= total) index = 0;

                const imgSrc =
                    previewImages.eq(index).find("img").attr("src") || "";
                if (!imgSrc) return;

                currentMobileIndex = index;

                const img = new Image();
                img.src = imgSrc;
                img.alt = "mobile-img";
                img.onload = function () {
                    imgMobContainer.html(img);
                };

                listItems.removeClass("list-item-active");
                const activeItem = listItems.eq(index);
                activeItem.addClass("list-item-active");

                if (scroll) {
                    activeItem[0].scrollIntoView({
                        behavior: "smooth",
                        block: "nearest",
                        inline: "center",
                    });
                }
            }

            showMobileImage(currentMobileIndex, false);

            block.find(".features__arrow--next").on("click", function () {
                showMobileImage(currentMobileIndex + 1);
            });

            block.find(".features__arrow--prev").on("click", function () {
                showMobileImage(currentMobileIndex - 1);
            });
        });
    }

    initMobileFeaturesSlider();

    $(document).ready(function () {
        updateMobileImagesOnLoad();
        showMobileImage(index);
    });

    let resizeTimeout;
    $(window).on("resize", function () {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(() => {
            updateMobileImagesOnLoad();
            updateDesktopImagesOnResize();
            initMobileFeaturesSlider();
        }, 150);
    });

    var currentIndex = 0;
    var $previewImages = $(".partners__benefits-card");
    var $sliderItems = $(".partners__benefits-slider-item");

    function showImage(index) {
        var $currentImage = $previewImages.eq(index);
        $sliderItems.removeClass("active").eq(index).addClass("active");

        if (!$currentImage.is(":visible")) {
            $previewImages.hide().eq(index).fadeIn().css("display", "flex");
        }
    }

    $sliderItems.on("click", function () {
        currentIndex = $(this).index();
        showImage(currentIndex);
    });

    $(".partners__benefits-slider-next").on("click", function () {
        currentIndex = (currentIndex + 1) % $sliderItems.length;
        showImage(currentIndex);
    });

    $(".partners__benefits-slider-before").on("click", function () {
        currentIndex =
            (currentIndex - 1 + $sliderItems.length) % $sliderItems.length;
        showImage(currentIndex);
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

    $(".header__links-item a[href='tariffs']").on("click", function (e) {
        e.preventDefault();
    });

    $(".header__links-item a")
        .not("[href='tariffs']")
        .on("click", function (e) {
            var currentUrl = window.location.origin;
            if (window.location.pathname !== "/") {
            }
        });

    /*
    $(".header__links").each(function () {

        var links = $(this).find(".header__links-item a");

        //links.eq(1).removeAttr('href');
        links.on("click", function (event) {
            var index = $(this).parent().index();
            /*$('#beta-test').fadeIn(300).css('display', 'flex');
                $('body').addClass('modal-open');
            } else {* /
            var parts = window.location.pathname.split("/");
            var pageName = parts[1];

            if (index === 2) {
                event.preventDefault();
                $(".presentation__wrapper").hide();
                $("body").removeClass("modal-open");
                $(".burger").removeClass("active");
            }
            if (pageName === "affiliate") {
                if (index === 3) {
                    event.preventDefault();
                    $(".presentation__wrapper").hide();
                    $("body").removeClass("modal-open");
                    $(".burger").removeClass("active");
                }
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

    $(
        "#feedback-form-phone, #beta-phone, #login-phone, #settings-phone, #input-tel"
    )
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
        /*
        let site_industry_id = $form
            .find("#feedback-form-site_industry_id")
            .val()
            .trim();
        */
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
            // site_industry_id: site_industry_id,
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

    /*
    $(".beta-test__form").on("submit", function (e) {
        e.preventDefault();

        let $form = $(this);
        $form.find(".error").addClass("hidden");

        let name = $form.find("#name").val().trim();
        let phone = $form.find("#beta-phone").val().trim();
        let url = $form.find("#url").val().trim();
        let site_industry_id = $form.find("#site_industry_id").val().trim();
        let message = $form.find("#message").val().trim();
        let error = false;

        if (!name) {
            error = true;
            $form.find(".error-name").removeClass("hidden");
        }
        if (!phone) {
            error = true;
            $form.find(".error-phone").removeClass("hidden");
        }
        if (!url) {
            error = true;
            $form.find(".error-url").removeClass("hidden");
        }
        if (!site_industry_id) {
            error = true;
            $form.find(".error-site_industry").removeClass("hidden");
        }
        if (!message) {
            error = true;
            $form.find(".error-message").removeClass("hidden");
        }
        if (error) return;

        let data = {
            name: name,
            phone: phone,
            url: url,
            // site_industry_id: site_industry_id,
            message: message,
        };

        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $("meta[name=csrf-token]").attr("content"),
            },
        });

        $.ajax({
            type: "POST",
            url: "/partnership-request",
            data: data,
            success: function (response) {
                if (
                    response &&
                    typeof response["status"] !== "undefined" &&
                    response["status"] == "success"
                ) {
                    $("#partnership_request_block").hide(); Приховати форму
                    $("#partnership_request_success").show(); Показати блок з повідомленням
                    setTimeout(function () {
                        $("#partnership_request_success").hide(); Сховати блок з повідомленням
                        $("#partnership_request_block").show(); Показати форму знову
                        $form[0].reset(); Очистити форму
                        $(".beta-test__form-wrapper").removeClass(
                            "input__full"
                        );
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
                // Обробка помилок
            },
        });
    });
    */

    $("#become-partner").on("submit", function (e) {
        e.preventDefault();
        let $form = $(this);
        $form.find(".error").addClass("hidden");

        let name = $form.find("#become-partner-name").val().trim();
        let phone = $form.find("#beta-phone").val().trim();
        let url = $form.find("#url").val().trim();
        let message = $form.find("#become-partner-message").val().trim();
        let error = false;

        if (!name) {
            error = true;
            $("#become-partner-name").addClass("input-error-affiliate");
        }
        if (!phone) {
            error = true;
            $form.find(".error-phone").removeClass("hidden");
            $("#beta-phone").addClass("input-error-affiliate");
        }
        if (!url) {
            error = true;
            $("#url").addClass("input-error-affiliate");
        }
        if (!message) {
            error = true;
            $("#become-partner-message").addClass("input-error-affiliate");
        }
        if (error) return;

        if (/<[a-z][\s\S]*>/i.test(message)) {
            alert(hacker_alert);
            return;
        }

        let data = {
            name: name,
            phone: phone,
            url: url,
            message: message,
        };

        $.ajaxSetup({
            headers: {
                "X-CSRF-TOKEN": $("meta[name=csrf-token]").attr("content"),
            },
        });

        $.ajax({
            type: "POST",
            url: "/partnership-request",
            data: data,
            success: function (response) {
                if (
                    response &&
                    typeof response["status"] !== "undefined" &&
                    response["status"] == "success"
                ) {
                    $(".beta-test__form-affiliate-success").css(
                        "display",
                        "flex"
                    );
                    setTimeout(function () {
                        $(".beta-test__form-affiliate-success").css(
                            "display",
                            "none"
                        );
                        $form[0].reset();
                        // Очистити форму
                        $(".beta-test__form-wrapper").removeClass(
                            "input__full"
                        );
                        $(
                            "#name, #beta-phone, #url, #theme, #message"
                        ).removeClass("input-error-affiliate");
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
                // Обробка помилок
                $(".beta-test__form-affiliate-error").css("display", "flex");
                setTimeout(function () {
                    $(".beta-test__form-affiliate-error").css(
                        "display",
                        "none"
                    );
                }, 8000);
            },
        });
    });

    let isSendingSMS = false;
    $(".login-popup__form").on("submit", function (e) {
        switch ($("#login_type").val()) {
            case "sms":
                if ($("#login-password-wrapper").css("display") == "none") {
                    e.preventDefault();

                    if (isSendingSMS) return;
                    isSendingSMS = true;

                    let $form = $(this);
                    $form.find(".error").addClass("hidden");

                    let phone = $form.find("#login-phone").val().trim();
                    let referral_code = $form.find("#referral_code").val();
                    if (referral_code) {
                        referral_code = referral_code.trim();
                    }

                    let error = false;
                    if (!phone) {
                        error = true;
                        $form.find(".error-phone").removeClass("hidden");
                    }

                    if (error) {
                        isSendingSMS = false;
                        return;
                    }

                    $form.find(".error-phone").addClass("hidden");
                    $form.find(".error-wrong_data").addClass("hidden");
                    $form.find(".error-expired_data").addClass("hidden");

                    let data = {
                        phone: phone,
                    };

                    if (referral_code) {
                        data.referral_code = referral_code;
                    }

                    $.ajaxSetup({
                        headers: {
                            "X-CSRF-TOKEN": $("meta[name=csrf-token]").attr(
                                "content"
                            ),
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
                                    response.info ===
                                        "Режим тестування надсилання")
                            ) {
                                $("#login-password-wrapper").show(300);
                                $("#resendsms").show(300);
                                $("#resendsms").addClass("resend-sms-button");
                                countdown();

                                console.log(response);
                            }
                        },
                        error: function (jqXHR, exception) {
                            isSendingSMS = false;
                        },
                    });
                }
                break;
            case "tg":
                break;
            default:
                e.preventDefault();
                break;
        }
    });

    $(".resend-button").on("click", function () {
        let $form = $(".login-popup__form");

        let phone = $form.find("#login-phone").val().trim();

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
                    $("#resendsms").attr("disabled", "disabled");
                    countdown();

                    console.log(response);
                }
            },
            error: function (jqXHR, exception) {
                // console.log(jqXHR);
                // console.log(exception);
            },
        });
    });

    $("#no_servers").on("click", function (e) {
        e.preventDefault();

        const url = $(this).attr("href");

        $.ajax({
            url: noFreeServersURL,
            data: userData,
            method: "POST",
            success: function () {
                window.location.href = url;
            },
        });
    });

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

    $(".error-button-js").on("click", function () {
        window.location.href = "/";
    });

    $(".arrow-flag").on("click", function (event) {
        event.stopPropagation();
        $(".hover-flag").addClass("active-lang");
    });
    $(document).on("click", function () {
        $(".hover-flag").removeClass("active-lang");
    });
    $(".hover-flag").on("click", function (event) {
        event.stopPropagation();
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

    $("#card_number").on("keydown", function (e) {
        var el = $(e.target);
        ccNumberInputOldValue = el.val();
        ccNumberInputOldCursor = el.prop("selectionEnd");
    });

    $("#card_number").on("input", function (e) {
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

    $("#card_validity").on("keydown", function (e) {
        const el = $(e.target);
        ccExpiryInputOldValue = el.val();
        ccExpiryInputOldCursor = el.prop("selectionEnd");
    });

    $("#card_validity").on("input", function (e) {
        const el = $(e.target);
        let newValue = unmask(el.val());
        if (newValue.length > 4) {
            newValue = newValue.slice(0, 4);
        }

        let formattedValue = "";
        if (newValue.length >= 2) {
            formattedValue =
                newValue.slice(0, 2) + ccExpirySeparator + newValue.slice(2, 4);
        } else {
            formattedValue = newValue;
        }

        el.val(formattedValue);

        const newCursorPosition = formattedValue.length;
        el.prop("selectionStart", newCursorPosition);
        el.prop("selectionEnd", newCursorPosition);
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
        var inputElement = $("#become-partner-theme");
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
        var inputElement = $("#feedback-form-theme");
        inputElement.val(value);
        var siteIndustryInputElement = $("#feedback-form-site_industry_id");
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
    const userDataBlock = () => {
        $("body").addClass("empty-user-data");
        $(".profile__header-new").addClass("disable");
        $(".empty-user-data .profile__nav-links > li > a").on(
            "click",
            function (e) {
                if ($(this).attr("href").indexOf("profile/payment") < 0) {
                    e.preventDefault(); // Зупиняє перехід за посиланням
                }
            }
        );
    };
    const userDataCheck = () => {
        const initials = $("#initials").val();
        const phone = $("#settings-phone").val();
        const email = $("#settings-email").val();

        if (initials === "" || phone === "" || email === "") {
            userDataBlock();
        }
        $(".profile__header-new").attr("disable", false);
    };
    userDataCheck();

    $(".settings__main-form").on("submit", function () {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        const initials = $("#initials").val();
        const phone = $("#settings-phone").val();
        const email = $("#settings-email").val();

        $(".input-error").removeClass("input-error");
        $("#emailFeedback").hide();

        let isValid = true;

        if (initials === "") {
            $("#initials").addClass("input-error");
            isValid = false;
        }
        if (phone === "") {
            $("#settings-phone").addClass("input-error");
            isValid = false;
        }
        if (email === "") {
            $("#settings-email").addClass("input-error");
            isValid = false;
        } else if (!emailRegex.test(email)) {
            $("#settings-email").addClass("input-error");
            $("#emailFeedback").css("display", "block");
            isValid = false;
        }

        return isValid;
    });

    $("#initials").on("click", function () {
        if ($("#initials").hasClass("input-error")) {
            $("#initials").removeClass("input-error");
            $("#initialsFeedback").css("display", "none");
        }
    });
    $("#settings-phone").on("click", function () {
        if ($("#settings-phone").hasClass("input-error")) {
            $("#settings-phone").removeClass("input-error");
            $("#phoneFeedback").css("display", "none");
        }
    });
    $("#settings-email").on("click", function () {
        if ($("#settings-email").hasClass("input-error")) {
            $("#settings-email").removeClass("input-error");
            $("#emailFeedback").css("display", "none");
        }
    });

    const exitModalShow = () => {
        const $links = $("a");
        const $modal = $("#exit-modal");
        const $leaveButton = $("#leaveButton");
        let targetUrl = null;

        $links.on("click", function (event) {
            const $link = $(this);

            if (
                $link.hasClass("hover-flag") ||
                $link.closest(".create__thank-link").length > 0
            ) {
                return;
            }

            event.preventDefault();
            targetUrl = $link.attr("href");
            $modal.show();
            $("body").addClass("modal-open");

            $leaveButton.attr("href", targetUrl);
        });

        $leaveButton.on("click", function () {
            if (targetUrl) {
                window.location.href = targetUrl;
            }
        });
    };
    if (window.location.pathname.includes("/profile/thankyou")) {
        $("body").addClass("modal-open");
        $("#save-pass-modal").show();
        exitModalShow();

        window.onbeforeunload = function (e) {
            return true;
        };
    }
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
        var passwordField = wrapper.find('input[type="text"]');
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

    $("input[type=radio][name=payment_method]").on("click", function () {
        if ($(this).closest(".create__payment-item").hasClass("active")) {
            return;
        }
        console.log(222);

        $(".create__payment-item").removeClass("active");
        $(this).closest(".create__payment-item").addClass("active");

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
                console.log(jqXHR);
                console.log(exception);
            },
        });
    });
    $(".create__cards-choice__item").on("click", function () {
        $(".create__cards-choice__item").removeClass("active");
        $(this).addClass("active");
    });

    $("#creation_form .create__cards .create__cards-choice__item").on(
        "click",
        function () {
            $(
                "#creation_form .create__cards #card_number, #creation_form .create__cards #card_validity, #creation_form .create__cards #card_cvv"
            ).val("");
            $(
                "#creation_form .create__cards #card_number, #creation_form .create__cards #card_validity, #creation_form .create__cards #card_cvv"
            )
                .parent()
                .removeClass("input__full");
            $(
                "#creation_form .create__cards input[type=checkbox][name=main]"
            ).prop("checked", false);
        }
    );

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
        $(this)
            .parent()
            .find("input[type=checkbox][name^=services]")
            .prop("checked", true);
    });

    $(".create__additional-delete").on("click", function () {
        $(this).hide();
        $(this).parent().find(".create__additional-add").css("display", "flex");
        $(this)
            .parent()
            .find("input[type=checkbox][name^=services]")
            .prop("checked", false);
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

        console.log(111);

        var freeDomainValue = "";

        if ($("#freedomain").val()) {
            freeDomainValue = $("#freedomain").val() + freeDomainRoot;
        }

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

    /*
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
    */

    $(".create__payment-button").on("click", function (e) {
        $("#creation_form").submit();

        $(`[data-step=5a]`).hide();
        $(`[data-step=6]`).show();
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

    /*
    $("form[id^=delete_card_form_]").on("submit", function (e) {
        if (confirm(deleteCardQuestion)) {
            return true;
        } else {
            return false;
        }
    });
    */

    $("form[id^=delete_card_form_]").on("submit", function (e) {
        e.preventDefault();
        const form = $(this);

        $("#delete-card").fadeIn(300);

        $(".projects-delete-card-button")
            .off("click")
            .on("click", function () {
                form.unbind("submit").submit();
                $("#delete-card").fadeOut(300);
            });
    });

    $(
        "#creation_form .create__cards #card_number, #creation_form .create__cards #card_validity, #creation_form .create__cards #card_cvv"
    ).on("keyup", function () {
        $("input[type=radio][name=card_id]").prop("checked", false);
        $(".create__cards-choice__item").removeClass("active");
    });

    function updateBannerImage(previewSrc, isPdf) {
        if (!isPdf && previewSrc) {
            $("#promoBanner").attr("src", previewSrc);
        }
    }

    $(".referal__promo-tariffs").on("click", function () {
        $(".referal__promo-tariffs").removeClass("active");
        $(this).addClass("active");
        $(".referal__promo-downloads").removeClass("active");
        $(
            `.referal__promo-downloads[data-tariff-id="${$(this).data(
                "tariff-id"
            )}"]`
        ).addClass("active");
    });

    $(".referal__promo-download").click(function () {
        $(".referal__promo-download").removeClass("active");
        $(this).addClass("active");

        let previewSrc = $(this).attr("data-preview-src");
        let isPdf = $(this).attr("data-download-type") === "pdf";

        updateBannerImage(previewSrc, isPdf);
    });

    let firstPromo = $(".referal__promo-download").first();
    if (firstPromo.length) {
        firstPromo.addClass("active");
        let previewSrc = firstPromo.attr("data-preview-src");
        let isPdf = firstPromo.attr("data-download-type") === "pdf";
        updateBannerImage(previewSrc, isPdf);
    }

    $(".payment-request__method-item").click(function () {
        $(".payment-request__method-item").removeClass("active");
        $(this).addClass("active");
    });
    $(".referal__link-button").click(function () {
        const text = $(".referal__link-input-text").text().trim();

        navigator.clipboard.writeText(text).then(() => {
            $(".copy-notification").addClass("show");

            setTimeout(() => {
                $(".copy-notification").removeClass("show");
            }, 2000);
        });
    });

    if (
        typeof minBalance !== "undefined" &&
        typeof minWithdrawalAmount !== "undefined" &&
        minBalance < minWithdrawalAmount
    ) {
        $(".referal__button").attr("disabled", true);
    } else {
        $(".referal__button").removeAttr("disabled");
    }

    $("#withdrawal-request-form").submit(function (event) {
        event.preventDefault();

        // Очищаем старые ошибки
        $("#withdrawal-request-form  [class^=error-]").text("").hide();

        let requestData = new FormData(
            document.querySelector("#withdrawal-request-form")
        );

        $.ajax({
            url: "/api/withdrawal",
            type: "POST",
            data: requestData,
            processData: false,
            contentType: false,
            success: function (response) {
                $("#payment-request").fadeOut(300);
                $("#payment-request-success").show();
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        // Вставляем новые ошибки
                        $.each(errors, function (key, messages) {
                            $(".error-" + key)
                                .text(messages[0])
                                .fadeIn();
                        });
                    }
                }
            },
        });
    });

    $(".articles__pagination-page").on("click", function () {
        $(".articles__pagination-page").removeClass("active");
        $(this).addClass("active");
    });

    $(".arrow-to-right").on("click", function () {
        let $currentPage = $(".articles__pagination-page.active");
        let $nextPage = $currentPage.next(".articles__pagination-page");

        if ($nextPage.length) {
            $currentPage.removeClass("active");
            $nextPage.addClass("active");
        }
    });

    $(".arrow-to-left").on("click", function () {
        let $currentPage = $(".articles__pagination-page.active");
        let $prevPage = $currentPage.prev(".articles__pagination-page");

        if ($prevPage.length) {
            $currentPage.removeClass("active");
            $prevPage.addClass("active");
        }
    });

    $(".step-up").on("click", function () {
        let currentValue = parseInt($(".show-on-page").val());

        if (currentValue < 10) {
            currentValue += 1;
            $(".show-on-page").val(currentValue);
        }
    });

    $(".step-down").on("click", function () {
        let currentValue = parseInt($(".show-on-page").val());
        if (currentValue > 1) {
            currentValue -= 1;
            $(".show-on-page").val(currentValue);
        }
    });

    var $roadmapItems = $(".roadmap__item");
    var $roadmap = $(".roadmap");

    if ($roadmapItems.length >= 4) {
        $roadmap.addClass("show-before").css("row-gap", "167px");
    } else {
        $roadmap.css("row-gap", "0");
    }

    if ($roadmapItems.length >= 7) {
        $roadmap.addClass("show-after");
    }

    $(".button__create-project-help").on("click", function () {
        var customDomainValue = $("#customdomain").val();
        var validDomainPattern = /^(([-\w]+(\.[-\w]+)?(\.[a-zA-Z]{2,}))+)$/i;

        if (
            customDomainValue === "" ||
            !validDomainPattern.test(customDomainValue)
        ) {
            $("#customdomain-block").addClass("input-error");
            $("#customdomain").addClass("input-error");
        } else {
            $("#customdomain, #customdomain-block").removeClass("input-error");

            helpData.tariff_id = $("#tariff_id").val();
            helpData.site_industry_id = $("#industry_id").val();
            helpData.message = helpData.message.replace(
                ":domain",
                $("#customdomain").val()
            );

            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $("meta[name=csrf-token]").attr("content"),
                },
            });

            $.ajax({
                type: "POST",
                url: "/preorder-create",
                data: helpData,
                success: function (response) {
                    console.log(response);
                    $(".feedback__thank-errors").html("");
                    $(".feedback__thank-content").show();
                    if (
                        response.errors &&
                        Array.isArray(response.errors) &&
                        response.errors.length
                    ) {
                        let errorsHTML = "";
                        $(".feedback__thank-content").hide();
                        response.errors.forEach(function (error) {
                            errorsHTML +=
                                '<p class="input-error">' + error + "</p>";
                        });

                        $(".feedback__thank-errors").html(errorsHTML);
                    } else if (response.success) {
                        $(".feedback__thank-errors").html("");
                        $(".feedback__thank-content")
                            .html("<p>" + response.message + "</p>")
                            .show();
                    }
                    $("#feedback").fadeIn(300).css("display", "flex");
                    $("body").addClass("modal-open");
                },
                error: function (jqXHR, exception) {
                    // console.log(jqXHR);
                    // console.log(exception);
                },
            });
        }
    });

    $("#blog_filter_form input, #blog_filter_form select").on(
        "change",
        function () {
            $("#blog_filter_form").submit();
        }
    );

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

    //ВАЛИДАЦИЯ
    $(".feedback__form-button").on("click", function (e) {
        e.preventDefault();
        var user_name = $("#feedback-form-name").val().trim();
        var valid = validateName(user_name);

        if (!valid) {
            $("#feedback-form-name")
                .parent()
                .find(".error")
                .removeClass("hidden");
        } else {
            $("#feedback-form-name").parent().find(".error").addClass("hidden");
            $("#feedback-form").submit();
        }
    });

    function validateName(name) {
        // Перевірка довжини
        if (name.length < 2 || name.length > 50) {
            return false;
        }

        // Перевірка дозволених символів
        var allowedPattern = /^[a-zA-Zа-яА-Я' -]+$/;
        if (!allowedPattern.test(name)) {
            return false;
        }

        // Заборона більше одного дефіса або апострофа поспіль
        if (/['-]{2,}/.test(name)) {
            return false;
        }

        // Пробіл, апостроф чи дефіс не можуть бути на початку чи в кінці
        if (/^[ ' -]|[ ' -]$/.test(name)) {
            return false;
        }

        // Перевірка змішування мов
        var isCyrillic = /[а-яА-Я]/.test(name);
        var isLatin = /[a-zA-Z]/.test(name);
        if (isCyrillic && isLatin) {
            return false;
        }

        return true;
    }

    $("#loginToWatch").on("click", function (e) {
        e.preventDefault();
        $("a.show__login-popup-form").trigger("click");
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

$("#our-products-open").on("click", function () {
    $("#backdrop-blocks-burger").css("right", "0");
});

$("#our-products-close").on("click", function () {
    $("#backdrop-blocks-burger").css("right", "-130%");
});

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

$(function () {
    $(".switch-button").each(function (index) {
        $(this).on("click", function () {
            $("#bg").css("transform", "translateX(" + index * 100 + "%)");

            $(".switch-button").each(function (i) {
                $(this).toggleClass("active", i === index);
            });
        });
    });
});

$(document).ready(function () {
    const $social = $(".footer__list-social");

    $social.after('<div id="social-placeholder"></div>');

    function moveSocial() {
        if ($(window).width() < 980) {
            if (
                !$("#footer__list-socials").has(".footer__list-social").length
            ) {
                $(".footer__list-social").appendTo("#footer__list-socials");
            }
        } else {
            if (
                !$("#social-placeholder").next().hasClass("footer__list-social")
            ) {
                $(".footer__list-social").insertBefore("#social-placeholder");
            }
        }
    }

    moveSocial();

    $(window).on("resize", moveSocial);
});

$("[id^=comment-parent-button]").on("click", function () {
    if (
        $(this).data("parent_id") &&
        $(this).data("parent_id") ==
            $("input[type=hidden][name=parent_id]").val()
    ) {
        $("[id^=comment-parent-button]").removeClass("active");
        $("input[type=hidden][name=parent_id]").val(0);
    } else {
        $("[id^=comment-parent-button]").removeClass("active");
        $(this).addClass("active");
        $("input[type=hidden][name=parent_id]").val($(this).data("parent_id"));
    }
});

$("[id^=comment-like-btn]").on("click", function () {
    const button = $(this);
    let idToPutLikesCount = $("#like-count" + $(this).data("comment_id"));

    $.ajax({
        type: "POST",
        url: "/api/togglelike",
        data: $(this).data(),
        success: function (response) {
            button.toggleClass("active");
            idToPutLikesCount.text(response.count);
        },
        error: function (jqXHR, exception) {
            // console.log(jqXHR);
            // console.log(exception);
        },
    });
});
function setRealViewportHeight() {
    const vh = window.innerHeight * 0.01;
    document.documentElement.style.setProperty("--vh", `${vh}px`);
}

window.addEventListener("resize", setRealViewportHeight);
window.addEventListener("DOMContentLoaded", setRealViewportHeight);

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

document.addEventListener("DOMContentLoaded", () => {
    const videoCards = document.querySelectorAll(".video-card");
    const modal = document.querySelector("#video-modal");
    const modalOverlay = document.querySelector(".video-modal-overlay");
    const modalClose = modal.querySelector(".video-modal-close");
    const videoContainer = document.querySelector("#video-container");

    videoCards.forEach((card) => {
        const previewVideo = card.querySelector(".video-preview-wrapper");
        if (previewVideo) {
            previewVideo.addEventListener("click", () => {
                const type = card.getAttribute("data-type");
                const src = card.getAttribute("data-src");

                let videoHTML = "";

                if (type === "youtube") {
                    videoHTML = `<iframe src="${src}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>`;
                } else if (type === "local") {
                    videoHTML = `<video controls autoplay width="100%" height="480">
                    <source src="${src}" type="video/mp4"></video>`;
                }

                videoContainer.innerHTML = videoHTML;
                modal.style.display = "block";
                document.body.style.overflow = "hidden";
            });
        }
    });
    function closeModal() {
        modal.style.display = "none";
        videoContainer.innerHTML = "";
        document.body.style.overflow = "";
    }

    modalClose.addEventListener("click", closeModal);
    modalOverlay.addEventListener("click", closeModal);
});

// const categoryMenu = document.querySelector(".category");
// const categorySubMenu = document.querySelector(".category_sub-menu");
// const labelCategory = document.querySelector(".label-category");
// const categoryArrow = document.querySelector(".category-arrow");

// document.addEventListener("click", function (e) {
//     const isClickedLabel = labelCategory.contains(e.target);

//     if (isClickedLabel) {
//         categorySubMenu.classList.toggle("active");
//         categoryArrow.classList.toggle("active");
//     } else {
//         categorySubMenu.classList.remove("active");
//         categoryArrow.classList.remove("active");
//     }
// });

$(document).ready(function () {
    var $wrapper = $(".custom-select-wrapper");
    var $trigger = $wrapper.find(".custom-select-trigger");
    var $triggerText = $wrapper.find(".custom-select-text");
    var $options = $wrapper.find(".custom-options");
    var $hiddenInput = $("#category_id");
    var $optionItems = $options.find("li");
    var $clearBtn = $wrapper.find(".clear-select");
    var defaultText = $triggerText.text();

    function updateClearButtonVisibility() {
        if ($hiddenInput.val()) {
            $clearBtn.show();
        } else {
            $clearBtn.hide();
        }
    }

    $trigger.on("click", function () {
        $options.toggle();
    });

    $optionItems.on("click", function () {
        var $this = $(this);
        $triggerText.text($this.text());
        $optionItems.removeClass("selected");
        $this.addClass("selected");
        $hiddenInput.val($this.data("value"));
        $options.hide();
        updateClearButtonVisibility();
    });

    $clearBtn.on("click", function (e) {
        e.stopPropagation();
        $triggerText.text(defaultText);
        $hiddenInput.val("");
        $optionItems.removeClass("selected");
        updateClearButtonVisibility();
    });

    $(document).on("click", function (e) {
        if (!$(e.target).closest(".custom-select-wrapper").length) {
            $options.hide();
        }
    });

    updateClearButtonVisibility();

    (function () {
        var $wrapperPage = $(
            ".articles__pagination-left-input .custom-select-wrapper"
        );
        var $triggerPage = $wrapperPage.find(".custom-select-trigger");
        var $triggerTextPage = $wrapperPage.find(".custom-select-text");
        var $optionsPage = $wrapperPage.find(".custom-options");
        var $hiddenInputPage = $wrapperPage.find("input[name='per_page']");
        var $optionItemsPage = $optionsPage.find("li");
        var defaultTextPage = $triggerTextPage.text();

        function updateClearButtonVisibilityPage() {
            var $clearBtnPage = $wrapperPage.find(".clear-select");
            if ($hiddenInputPage.val()) {
                $clearBtnPage.show();
            } else {
                $clearBtnPage.hide();
            }
        }


        $optionItemsPage.on("click", function () {
            var $this = $(this);
            $triggerTextPage.text($this.text());
            $optionItemsPage.removeClass("selected");
            $this.addClass("selected");
            $hiddenInputPage.val($this.data("value"));
            $("#per_page").val($this.data("value"));
            $optionsPage.hide();
            $("#blog_filter_form").submit();
            updateClearButtonVisibilityPage();
        });

        var $clearBtnPage = $wrapperPage.find(".clear-select");
        $clearBtnPage.on("click", function (e) {
            e.stopPropagation();
            $triggerTextPage.text(defaultTextPage);
            $hiddenInputPage.val("");
            $optionItemsPage.removeClass("selected");
            updateClearButtonVisibilityPage();
        });

        $(document).on("click", function (e) {
            if (
                !$(e.target).closest(
                    ".articles__pagination-left-input .custom-select-wrapper"
                ).length
            ) {
                $optionsPage.hide();
            }
        });

        updateClearButtonVisibilityPage();
    })();

    (function () {
        var $wrapper = $(".articles__filter-time .custom-select-wrapper");
        var $triggerText = $wrapper.find(".custom-select-text");
        var $options = $wrapper.find(".custom-options");
        var $hiddenInput = $wrapper.find("input[name='period']");
        var $optionItems = $options.find("li");

        $optionItems.on("click", function () {
            var $this = $(this);
            $triggerText.text($this.text());
            $optionItems.removeClass("selected");
            $this.addClass("selected");
            $hiddenInput.val($this.data("value"));
            $options.hide();

            $("#blog_filter_form").submit();
        });

        $(document).on("click", function (e) {
            if (
                !$(e.target).closest(
                    ".articles__filter-time .custom-select-wrapper"
                ).length
            ) {
                $options.hide();
            }
        });
    })();

    const labels = document.querySelectorAll(".articles__filter-category-item");

    labels.forEach((label) => {
        label.addEventListener("click", () => {
            const inputId = label.getAttribute("for");
            const input = document.getElementById(inputId);

            if (input) {
                input.checked = true;
                const changeEvent = new Event("change", { bubbles: true });
                input.dispatchEvent(changeEvent);
            }
        });

        const inputId = label.getAttribute("for");
        const input = document.getElementById(inputId);
        if (input && input.checked) {
            label.classList.add("active");
        }
    });

    document
        .querySelectorAll('input[type="radio"][name="category_id"]')
        .forEach((input) => {
            input.addEventListener("change", () => {
                labels.forEach((label) => label.classList.remove("active"));
                const label = document.querySelector(
                    `label[for="${input.id}"]`
                );
                if (label) label.classList.add("active");
            });
        });
});

// document.addEventListener("DOMContentLoaded", function () {
//     const submitBtnForm = document.querySelector(".popup-auth-apply");

//     submitBtnForm.addEventListener("click", function handleClick(e) {
//         submitBtnForm.disabled = true;
//     });
// });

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
