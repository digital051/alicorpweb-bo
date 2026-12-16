/*!
* Start Bootstrap - Freelancer v7.0.7 (https://startbootstrap.com/theme/freelancer)
* Copyright 2013-2023 Start Bootstrap
* Licensed under MIT (https://github.com/StartBootstrap/startbootstrap-freelancer/blob/master/LICENSE)
*/
//
// Scripts
// 



window.addEventListener('DOMContentLoaded', event => {

    // Activate Bootstrap scrollspy on the main nav element
    const mainNav = document.body.querySelector('#mainNav');
    if (mainNav) {
        new bootstrap.ScrollSpy(document.body, {
            target: '#mainNav',
            rootMargin: '0px 0px -40%',
        });
    };

/*chart*/
const ctx = document.getElementById('myChart');

if(ctx){
    new Chart(ctx, {

        type: 'pie',
        data: {
            labels: ['Grupo Romero', 'Fondos de Pensiones - Perú', 'Institucionales', 'Otros'],
            datasets: [{
                label: '%',
                data: [84.6, 1.9, 2.0, 11.5],
                borderWidth: 1,
                backgroundColor: ["#FF7071", "#A7CD67", "#6C78CA", "#E4E4EB"],
            }]
        },

        options: {

            responsive: true,
            maintainAspectRatio: false, 

            plugins: {
                legend: {
                    display: false,
                },
                customCanvasBackgroundColor: {
                    color: 'white',
                }

            }

        }
    });
}


});

/*select ubicaciones*/
    $(".sort-select").on('change', function(){
    var selected = $(this).find(":selected").attr("data-target");
    $(".sort-box").hide();
    $(".sort-box" + "." + selected).fadeIn();
    if (selected == "all"){
            $(".sort-box").fadeIn();
    }
});

var owl_slider_home_banner = $('.slider-home-banner');
owl_slider_home_banner.owlCarousel({
    loop: true,
    item: 1,
    nav: false,
    dots: true,
    smartSpeed: 600,
    autoplay: true,
    autoplayTimeout: 9000,
    mouseDrag: false,
    responsive:{
        0:{
            items:1,
            center: false,
            dots: true
        },
        600:{
            items:1,
            center: false,
            dots: true
        },
        1000:{
            center: false,
            loop: true,
            items: 1,
            nav: false,
            autoplay: true,
            smartSpeed: 600,
            dots: true
        }
    }
})

var owl_slider_marcas = $('.slider-marcas');
owl_slider_marcas.owlCarousel({
    center: true,
    loop: true,
    margin:30,
    nav: false,
    dots: false,
    smartSpeed: 200,
    autoplay: true,
    autoplayTimeout: 4000,
    mouseDrag: false,
    responsive:{
        0:{
            items:1,
            center: false,
            dots: true
        },
        600:{
            items:2,
            center: false,
            dots: true
        },
        1000:{
            center: false,
            loop: true,
            items: 6,
            nav: false,
            margin: 30,
            autoplay: true,
            smartSpeed: 600
        }
    }
})

var owl_slider_marcas_ecu = $('.slider-marcas-ecu');
owl_slider_marcas_ecu.owlCarousel({
    center: true,
    loop: false,
    margin:30,
    nav: false,
    dots: false,
    smartSpeed: 600,
    autoplay: true,
    autoplayTimeout: 9000,
    mouseDrag: false,
    responsive:{
        0:{
            items:1,
            center: false,
            dots: true
        },
        600:{
            items:2,
            center: false,
            dots: true
        },
        1000:{
            center: false,
            items: 6,
            nav: false,
            margin: 30,
            autoplay: true,
            smartSpeed: 600
        }
    }
})

var owl_slider_dividendos = $('.slider-items-dividendos');
owl_slider_dividendos.owlCarousel({
    center: true,
    loop: true,
    margin:30,
    nav: true,
    dots: false,
    smartSpeed: 600,
    autoplay: false,
    autoplayTimeout: 9000,
    mouseDrag: false,
    responsive:{
        0:{
            items:1,
            center: false
        },
        600:{
            items:1,
            center: false
        },
        1200:{
            center: false,
            loop: true,
            items: 3,
            nav: true,
            margin: 30,
            autoplay: false,
            smartSpeed: 600
        }
    }
})

var owl_slider_dividendos_bo = $('.slider-items-dividendos-bo');
owl_slider_dividendos_bo.owlCarousel({
    center: true,
    loop: true,
    margin:30,
    nav: true,
    dots: false,
    smartSpeed: 600,
    autoplay: true,
    autoplayTimeout: 9000,
    mouseDrag: false,
    responsive:{
        0:{
            items:1,
            center: false
        },
        600:{
            items:1,
            center: false
        },
        1200:{
            center: false,
            loop: true,
            items: 2,
            nav: true,
            margin: 30,
            autoplay: true,
            smartSpeed: 600
        }
    }
})


var owl_slider_sostenibilidad = $('.slider-items-sostenibilidad');
owl_slider_sostenibilidad.owlCarousel({
    center: true,
    loop: true,
    margin:30,
    nav: true,
    dots: false,
    smartSpeed: 400,
    autoplay: true,
    autoplayTimeout: 10000,
    mouseDrag: false,
    responsive:{
        0:{
            items:1,
            center: false
        },
        600:{
            items:1,
            center: false
        },
        1000:{
            center: false,
            loop: true,
            items: 3,
            nav: true,
            margin: 30,
            autoplay: true,
            smartSpeed: 600
        }
    }
})

var owl_slider_tab = $('.slider-tab');
owl_slider_tab.owlCarousel({
    center: true,
    loop: false,
    margin:30,
    nav: true,
    dots: false,
    smartSpeed: 600,
    autoplay: false,
    autoplayTimeout: 9000,
    mouseDrag: false,
    responsive:{
        0:{
            items:3,
            center: false
        },
        600:{
            items:3,
            center: false
        },
        1000:{
            center: false,
            loop: false,
            items: 5,
            nav: true,
            margin: 30,
            autoplay: false
        }
    }
})

var owl_slider_consumo = $('.slider-consumo');
owl_slider_consumo.owlCarousel({
    center: true,
    loop: false,
    margin:0,
    nav: true,
    dots: false,
    smartSpeed: 600,
    autoplay: false,
    autoplayTimeout: 9000,
    mouseDrag: false,
    responsive:{
        0:{
            items:1,
            center: false,
            dots: false
        },
        600:{
            items:1,
            center: false,
            dots: false
        },
        1000:{
            center: false,
            loop: false,
            items: 4,
            nav: true,
            margin: 0,
            autoplay: false
        }
    }
})

var owl_slider_consumo2 = $('.slider-consumo2');
owl_slider_consumo2.owlCarousel({
    center: true,
    loop: false,
    margin:0,
    nav: true,
    dots: false,
    smartSpeed: 600,
    autoplay: false,
    autoplayTimeout: 9000,
    mouseDrag: false,
    responsive:{
        0:{
            items:1,
            center: false,
            dots: false
        },
        600:{
            items:1,
            center: false,
            dots: false
        },
        1000:{
            center: false,
            loop: false,
            items: 4,
            nav: true,
            margin: 0,
            autoplay: false
        }
    }
})

var owl_slider_valores = $('.slider-valores');
owl_slider_valores.owlCarousel({
    center: true,
    loop: false,
    margin: 30,
    nav: false,
    dots: true,
    smartSpeed: 600,
    autoplay: false,
    autoplayTimeout: 9000,
    mouseDrag: false,
    responsive:{
        0:{
            items:1,
            center: false,
            mouseDrag: true,
            dots: true
        },
        600:{
            items:1,
            center: false,
            mouseDrag: true,
            dots: true
        },
        1000:{
            center: false,
            loop: false,
            items: 2,
            nav: false,
            margin: 30,
            dots: true,
            mouseDrag: true,
            autoplay: false
        }
    }
})


var owl_slider_kit_inversionistas = $('.slider-kit-inversionistas');
owl_slider_kit_inversionistas.owlCarousel({
    center: true,
    loop: false,
    margin:30,
    nav: true,
    dots: false,
    smartSpeed: 600,
    autoplay: false,
    autoplayTimeout: 9000,
    mouseDrag: false,
    responsive:{
        0:{
            center: false,
            loop: false,
            items: 1,
            nav: true,
            margin: 0,
            autoplay: false
        },
        600:{
            center: false,
            loop: false,
            items: 2,
            nav: true,
            margin: 40,
            autoplay: false
        },
        1000:{
            center: false,
            loop: false,
            items: 5,
            nav: false,
            margin: 40,
            autoplay: false,
            mouseDrag: false
        }
    }
})

var owl_slider_inversion = $('.slider-items-inversion');
owl_slider_inversion.owlCarousel({
    center: true,
    loop: true,
    margin:2,
    nav: true,
    dots: false,
    smartSpeed: 600,
    autoplay: false,
    autoplayTimeout: 9000,
    mouseDrag: false,
    responsive:{
        0:{
            items:1,
            center: false
        },
        600:{
            items:1,
            center: false
        },
        1200:{
            center: false,
            loop: true,
            items: 3,
            nav: true,
            margin: 2,
            autoplay: true,
            smartSpeed: 600
        }
    }
})

$(document).on('shown.bs.tab', 'button[data-bs-toggle="tab"], button[data-bs-toggle="pill"]', function (e) {
    var target = $(e.target).attr('data-bs-target');

    if (!target) {
        return;
    }

    $(target)
        .find('.owl-carousel.owl-loaded')
        .trigger('refresh.owl.carousel');
});

//Wow
    
new WOW().init();

/*video mp4 modal*/

/*$(function(){
    $('#video2024').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('video')[0].pause();
    });
});*/

$(function(){
    $('#video2024').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre2-2024').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre3-2024').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre1-2023').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre2-2023').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});
$(function(){
    $('#trimestre3-2023').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre4-2023').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre1-2022').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre2-2022').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});
$(function(){
    $('#trimestre3-2022').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre4-2022').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});


$(function(){
    $('#trimestre1-2021').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre2-2021').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});
$(function(){
    $('#trimestre4-2021').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});


$(function(){
    $('#trimestre1-2020').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre2-2020').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});
$(function(){
    $('#trimestre3-2020').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre4-2020').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});


$(function(){
    $('#trimestre1-2019').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre2-2019').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});
$(function(){
    $('#trimestre3-2019').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre4-2019').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre1-2018').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre2-2018').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});
$(function(){
    $('#trimestre3-2018').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre4-2018').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre1-2017').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre2-2017').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});
$(function(){
    $('#trimestre3-2017').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre4-2017').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});


$(function(){
    $('#trimestre1-2016').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre2-2016').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});
$(function(){
    $('#trimestre3-2016').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre4-2016').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre1-2015').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre2-2015').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});
$(function(){
    $('#trimestre3-2015').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre4-2015').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});


$(function(){
    $('#trimestre1-2014').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre2-2014').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});
$(function(){
    $('#trimestre3-2014').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre4-2014').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});


$(function(){
    $('#trimestre1-2013').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre2-2013').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});
$(function(){
    $('#trimestre3-2013').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre4-2013').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre1-2012').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre2-2012').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});
$(function(){
    $('#trimestre3-2012').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre4-2012').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre1-2011').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre2-2011').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});
$(function(){
    $('#trimestre3-2011').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

$(function(){
    $('#trimestre4-2011').modal({
        show: false
    }).on('hidden.bs.modal', function(){
        $(this).find('audio')[0].pause();
    });
});

/*fin*/

$('.flip').hover(function(){
    $(this).find('.card').toggleClass('flipped');

});

// (() => {
//     'use strict'
//
//     document.querySelector('#navbarSideCollapse').addEventListener('click', () => {
//         document.querySelector('.offcanvas-collapse').classList.toggle('show')
//     })
// })()

function changeImage(imageSrc) {
    document.getElementById('tab-image').src = imageSrc;
}

$("a.btn-share-fb").on("click", function (e) {
    e.preventDefault();
    var url = window.location.href;
    fbDialog.share(url);

});
document.addEventListener("DOMContentLoaded", function() {
    // Seleccionar automáticamente el año más reciente y el mes de enero
    var latestYearTab = document.getElementById("ma-25-tab");
    var januaryTab = document.getElementById("ma-enero-tab");
    var januaryPane = document.getElementById("ma-enero-tab-pane");

    if (latestYearTab && januaryTab && januaryPane) {
        latestYearTab.classList.add("active");
        januaryTab.classList.add("active");
        januaryPane.classList.add("show", "active");
    }
});


// new menu rwd//
// When user scrolls down 920px from the top of the document, show the button
  
