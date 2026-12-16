var altura;
var ancho;
var owl1;
var alto_header;
var alto_body;

jQuery(window).on("load",function() {
    jQuery(".overlay").fadeOut("slow");
    // jQuery("body").delay(4000).queue(function(nxt) {
    //       jQuery(this).addClass('active');
    // });
    jQuery(".bloque-intro").addClass("active");
    jQuery("#inicio h1").delay(2500).fadeIn("slow");
    jQuery("header").delay(3000).fadeIn("slow");
    jQuery(".bloque-negro img").addClass("active");
    jQuery(".botonera-redes").addClass("active");
    // jQuery("header").removeClass("escondido",function(){
    // });

    intro();
    calcularcabecera();
});


jQuery(document).ready(function(){

    jQuery(".btn-ampliar").click(function(e){
        e.preventDefault();
        var boton = jQuery(this);
        boton.find(".fa-plus").toggle();
        boton.find(".fa-minus").toggle();
        boton.closest(".bloque-empresa").find("p").slideToggle();
    });

    jQuery("#estrategia-2 .tab").click(function(e){
        e.preventDefault();
        jQuery("#estrategia-2 .tab").removeClass("seleccionado");
        jQuery("#estrategia-2 .cuerpo-tab").removeClass("open");
        var boton = jQuery(this);
        boton.addClass("seleccionado");
        jQuery("#estrategia-2 .cuerpo-tab").eq(boton.index()).addClass("open");
    });

    jQuery("#desempeno .tab").click(function(e){
        e.preventDefault();
        jQuery("#desempeno .tab").removeClass("seleccionado");
        jQuery("#desempeno .cuerpo-tab").removeClass("open");
        var boton = jQuery(this);
        boton.addClass("seleccionado");
        jQuery("#desempeno .cuerpo-tab").eq(boton.index()).addClass("open");
    });

    jQuery(".burguer").click(function(e){
        e.preventDefault();
        jQuery("header.fondo").toggleClass("open");
        jQuery(".burguer").toggleClass("open");
        jQuery(".lista-menu-alterno").toggleClass("open");
        jQuery(".burguer i").toggleClass("fa-bars").toggleClass("fa-times");
    });

    // jQuery(".cerrar").click(function(){
    //     jQuery("header").removeClass("open");
    //     jQuery(".lista-menu").removeClass("open");  
    // });

    // jQuery(".detalle-estrategia").hover(function(e){
    //      e.preventDefault();   
    //     jQuery(".cuerpo-detalle-etsrategia").fadeIn("slow");
    // },function(){
    //     jQuery(".cuerpo-detalle-etsrategia").fadeOut("slow");
    // }); 

    jQuery('.boton-ver-detalle').click(function(e){
        e.preventDefault();
    })

    jQuery('#estrategia .fondo-boton').click(function(e){
       e.preventDefault();

        jQuery("#estrategia-2 .tab").removeClass("seleccionado");
        jQuery("#estrategia-2 .cuerpo-tab").removeClass("open");
        var boton = jQuery('#estrategia .fondo-boton').index(this);
        jQuery("#estrategia-2 .tab").eq(boton).addClass("seleccionado");
        jQuery("#estrategia-2 .cuerpo-tab").eq(boton).addClass("open");


       var target = this.hash;
        target = jQuery(target);
         if(jQuery(target).length > 0)
        {
            setTimeout(function(){
                // jQuery('html, body').stop().animate({
                //     'scrollTop': target.offset().top - altura +1}, 600, 'swing', function () {
                // });
                jQuery('html, body').stop().animate({
                    'scrollTop': target.offset().top - altura +1}, 600, 'swing', function () {
                });
             },400);
        }
    });

    jQuery('.lista-menu a[href^="#"],.lista-menu-alterno a[href^="#"],.lista-menu-footer a[href^="#"]').on('click', function (e) {
        e.preventDefault();
        // jQuery("header").removeClass("fondo");
        jQuery("header").removeClass("open");
        jQuery(".lista-menu-alterno").removeClass("open");
        jQuery(".burguer").removeClass("open");;
        jQuery(".burguer i").addClass("fa-bars").removeClass("fa-times");
        calcularcabecera();
        var target = this.hash;
        // var menu = target;
        target = jQuery(target);
         if(jQuery(target).length > 0)
        {
            setTimeout(function(){
                // jQuery('html, body').stop().animate({
                //     'scrollTop': target.offset().top - altura +1}, 600, 'swing', function () {
                // });
                jQuery('html, body').stop().animate({
                    'scrollTop': target.offset().top - altura +1}, 600, 'swing', function () {
                });
             },400);
        }
    });

    jQuery(".titulo-acordion").click(function(){
        if(jQuery(this).hasClass("boton-abierto"))
        {
            jQuery(this).removeClass("boton-abierto");
        }else{
            jQuery(".titulo-acordion").removeClass("boton-abierto"); 
            jQuery(this).addClass("boton-abierto");
        }
        jQuery(".cuerpo-acordion").stop().slideUp("slow");
        jQuery(this).next(".cuerpo-acordion").stop().slideToggle();
    });

    var s1 = jQuery('.slider');
    s1.owlCarousel({
        center: true,
        items : 1,
        itemsDesktop : false,
        itemsDesktopSmall : false,
        itemsTablet: false,
        itemsMobile : false,
        margin:15,
        loop:true,
        dots:false,
        nav:false,
        responsive:{
            0:{
                items:1,
                autoHeight:true,
            },
            768:{
                items:1,
                autoHeight:true,
            },
            1200:{
                items:1,
                autoHeight:true,
            }
        }
    });

    jQuery(".hito-1.item-anterior").click(function (e) {
        e.preventDefault();
        s1.trigger('prev.owl.carousel');
    });

    jQuery(".hito-1.item-siguiente").click(function (e) {
        e.preventDefault();
        s1.trigger('next.owl.carousel');
    });


});

function intro()
{
    var wow = new WOW();
    wow.init();

    const counterUp = window.counterUp.default

    var lista = document.getElementsByClassName('counter')

    for (var i = 0; i < lista.length; i++) {
        new Waypoint({
            element: lista[i],
            handler: function() {

               counterUp(this.element, {
                    duration: 1200,
                    delay: 10,
                } )
               this.destroy()
            },
            offset: 'bottom-in-view',
        })
    }
}

function calcularcabecera()
{   
    ancho = jQuery(window).width();
    alto_body = jQuery(window).innerHeight() ;
    alto_header = Math.round(jQuery("header").outerHeight()) + 1;
    altura = jQuery("header").innerHeight();

    jQuery("#inicio").attr("style","");

    if(jQuery(window).width() < 768)
    {
       // jQuery("header .container-especial .lista-menu").css("padding-top",altura);
    }else{
        //jQuery("#inicio").css({"min-height" : alto_body - alto_header});
    }

    if(jQuery("header").offset().top > altura)
    {
        jQuery("header").addClass("fondo");
        jQuery("header").attr("style","");
    }else{

        jQuery("header").removeClass("fondo").removeClass("open");
        jQuery(".lista-menu-alterno").removeClass("open");
        jQuery(".burguer").removeClass("open");;
        jQuery(".burguer i").addClass("fa-bars").removeClass("fa-times");
    }
}

jQuery(window).resize(function() {
    setTimeout(function(){
        calcularcabecera();
    }, 1000);

    jQuery(".bloque-reconocimiento").removeClass("seleccionado"); 
    jQuery(".columna-desempeno").removeClass("seleccionado");
    jQuery(".detalle-estrategia").removeClass("seleccionado");
    jQuery("header").removeClass("open");
    jQuery(".lista-menu-alterno").removeClass("open");
    jQuery(".burguer").removeClass("open");;
    jQuery(".burguer i").addClass("fa-bars").removeClass("fa-times");
});

jQuery(document).on("scroll", onScroll);

function onScroll(event){
    if(jQuery(window).scrollTop() > altura)
    {
        jQuery("header").addClass("fondo");
        jQuery("header").attr("style","");
    }else{
        jQuery("header").removeClass("fondo").removeClass("open");
        jQuery(".lista-menu-alterno").removeClass("open");
        jQuery(".burguer").removeClass("open");;
        jQuery(".burguer i").addClass("fa-bars").removeClass("fa-times");
    }

    var scrollPos = jQuery(document).scrollTop();
    jQuery('section').each(function () {
        var currLink = jQuery(this);
        var tag = currLink.attr("id");
        if (Math.round(Math.round(currLink.offset().top) - alto_header) <= Math.round(scrollPos) && Math.round(Math.round(currLink.offset().top)  - alto_header) + Math.round(currLink.outerHeight()) > Math.round(scrollPos)) {
            jQuery('nav.lista-menu a[href="#'+tag+'"]').stop().addClass("seleccionado");
        }else{
            jQuery('nav.lista-menu a[href="#'+tag+'"]').stop().removeClass("seleccionado").stop();
        }
    })
}

    jQuery(document).on({
        mouseenter: function () {
            if(ancho >= 1200)
            {
              jQuery(this).addClass("seleccionado"); 
            }
        },
        mouseleave: function () {
            if(ancho >= 1200)
            {
               jQuery(this).removeClass("seleccionado");
           }
        }
    }, ".detalle-estrategia"); 

    jQuery(document).on({
        mouseenter: function () {
            if(ancho >= 1200)
            {
              jQuery(this).addClass("seleccionado"); 
            }
        },
        mouseleave: function () {
            if(ancho >= 1200)
            {
               jQuery(this).removeClass("seleccionado");
           }
        }
    }, ".columna-desempeno"); 

    jQuery(document).on({
        mouseenter: function () {
            if(ancho >= 1200)
            {
              jQuery(this).addClass("seleccionado"); 
            }
        },
        mouseleave: function () {
            if(ancho >= 1200)
            {
               jQuery(this).removeClass("seleccionado");
           }
        }
    }, ".bloque-reconocimiento"); 

    
    jQuery('.detalle-estrategia').click(function(e){
        if(ancho < 1200)
        {
            jQuery(this).toggleClass("seleccionado"); 
        }
    })

    jQuery('#desempeno .boton-ver-detalle').click(function(e){
        if(ancho < 1200)
        {

            if(jQuery(this).closest(".columna-desempeno").hasClass("seleccionado"))
            {
                jQuery(this).closest(".columna-desempeno").removeClass("seleccionado");
            }else{
                jQuery(".columna-desempeno").removeClass("seleccionado"); 
                jQuery(this).closest(".columna-desempeno").addClass("seleccionado");
            }
            //jQuery(".columna-desempeno").stop().removeClass("seleccionado");
            //jQuery(this).next(".cuerpo-acordion").stop().slideToggle();
            //jQuery(this).closest(".columna-desempeno").toggleClass("seleccionado"); 
        }
    })

    jQuery('.bloque-reconocimiento .boton-ver-detalle').click(function(e){
        if(ancho < 1200)
        {
            jQuery(this).closest(".bloque-reconocimiento").toggleClass("seleccionado"); 
        }
    })

