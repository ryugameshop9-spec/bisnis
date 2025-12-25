$(() => {
    $("[data-expand]").on("click", function (e) {
        $(this).children("img").toggleClass("-rotate-180");
        
        // if (window.innerWidth <= 768) { // berlaku ketika tampilan mobile
        //     $("[data-expand]").each(function() {
        //         let target = $(`#${$(this).data("expand")}`);
        //         if (target.is(":visible") && this !== e.currentTarget) {
        //             target.slideUp();
        //             $(this).children("img").removeClass("-rotate-180");
        //         }
        //     });
        // }

        // Toggle the clicked accordion
        let target = $(`#${$(this).data("expand")}`);
        target.slideToggle();
    });
});



