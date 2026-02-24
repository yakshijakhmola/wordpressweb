
AOS.init();
// var swiper = new Swiper('.photogallery', {
//   centeredSlides: true,
//   loop: true,
//   slidesPerView: 'auto',
//   autoplay: {
//       delay: 500,
//   },
//   navigation: {
//       nextEl: '.swiper-button-next',
//       prevEl: '.swiper-button-prev',
//   },
//   breakpoints: {

//       640: {
//           slidesPerView: 2.5,
//       },
//       768: {
//           slidesPerView: 2.75,
//       },
//       1080: {
//           slidesPerView: 3.25,
//       },
//       1280: {
//           slidesPerView: 3,
//       },
//   },
// });
var swiper = new Swiper(".videoslider", {
  slidesPerView: 1,
  spaceBetween: 10,
  loop: false,
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
});
var swiper = new Swiper(".event-gallery", {
  slidesPerView: 2,
  spaceBetween: 10,
  loop: true,
  autoplay: {
    delay: 1000,
    disableOnInteraction: false,
  },
  pagination: {
    el: "",
    clickable: true,
  },
  breakpoints: {
    640: {
      slidesPerView: 2,
      spaceBetween: 10,
    },
    768: {
      slidesPerView: 3,
      spaceBetween: 10,
    },
    1024: {
      slidesPerView: 3.6,
      spaceBetween: 10,
    },
  },
});
var swiper = new Swiper(".founderslider", {
  slidesPerView: 1,
  spaceBetween: 10,
  loop: true,
  autoplay: {
    delay: 1000,
    disableOnInteraction: false,
  },
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  breakpoints: {
    640: {
      slidesPerView: 2,
      spaceBetween: 10,
    },
    768: {
      slidesPerView: 5,
      spaceBetween: 10,
    },
    1024: {
      slidesPerView: 5,
      spaceBetween: 10,
    },
  },
});
var swiper = new Swiper(".empoweringslider", {
  slidesPerView: 1,
  spaceBetween: 10,
  loop: true,
  autoplay: {
    delay: 2500,
    disableOnInteraction: false,
  },
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  breakpoints: {
    640: {
      slidesPerView: 2,
      spaceBetween: 10,
    },
    768: {
      slidesPerView: 2,
      spaceBetween: 10,
    },
    1024: {
      slidesPerView: 3.5,
      spaceBetween: 10,
    },
  },
});
var swiper = new Swiper(".success-slider", {
  slidesPerView: 1,
  loop: true,
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  breakpoints: {
    640: {
      slidesPerView: 1,
    },
    768: {
      slidesPerView: 1,
    },
    1024: {
      slidesPerView: 1,
    },
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
});
var swiper = new Swiper(".learning-kitslider", {
  slidesPerView: 3,
  centeredSlides: true,
  loop: true,
  autoplay: {
    delay: 500,
  },
  pagination: {
    el: ".swiper-pagination",
  },
  breakpoints: {

    640: {
      slidesPerView: 3,
    },
    768: {
      slidesPerView: 5,
    },
    1080: {
      slidesPerView: 7,
    },
    1280: {
      slidesPerView: 7,
    },
  },
});
var swiper = new Swiper(".memorycardswiper", {
  slidesPerView: 1,
  spaceBetween: 10,
  loop: true,
  autoplay: {
    delay: 2500,
    disableOnInteraction: false,
  },
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  breakpoints: {
    640: {
      slidesPerView: 2,
      spaceBetween: 10,
    },
    768: {
      slidesPerView: 3,
      spaceBetween: 10,
    },
    1024: {
      slidesPerView: 4,
      spaceBetween: 10,
    },
  },
});
var openmenu = document.getElementById("openmenu");
var closemenu = document.getElementById("closebtn");
var mobilemenu = document.getElementById("mobilemenu");


openmenu.addEventListener("click", function () {
  mobilemenu.classList.add("active");
});
closemenu.addEventListener("click", function () {
  mobilemenu.classList.remove("active");
});

var openform = document.getElementById("openform");
var formdesignclose = document.getElementById("formdesignclose");
var closeform = document.getElementById("closeform");

openform.addEventListener("click", function () {
  formdesignclose.classList.add("active");
});
closeform.addEventListener("click", function () {
  formdesignclose.classList.remove("active");
})

function validateInput() {
  let inputField = document.getElementById('usernumber');
  let inputValue = inputField.value.trim();
  inputValue = inputValue.replace(/\D/g, '');
  if (inputValue.length > 10) {
    inputValue = inputValue.slice(0, 10);
  }
  inputField.value = inputValue;
}

// const exploreCards = document.querySelectorAll(".explore-card");
// exploreCards.forEach((card) => {
//   card.addEventListener("click", () => {
//     card.classList.toggle("active");
//   });
// });

// Start banner here
const sliderContainer = document.getElementById("banner-design-1");
let currentIndex = 0;
let autoSlide;

// Function to move to the next slide
function slideToNext() {
    currentIndex = (currentIndex + 1) % sliderContainer.children.length;
    sliderContainer.scrollTo({
        left: sliderContainer.clientWidth * currentIndex,
        behavior: 'smooth'
    });
}

// Start auto-sliding every 2 seconds
function startAutoSlide() {
    autoSlide = setInterval(slideToNext, 4000);
}

// Stop auto-sliding
function stopAutoSlide() {
    clearInterval(autoSlide);
}


startAutoSlide();

const actionButton = document.getElementById("actionButton")
const actionButton2 = document.getElementById("actionButton2")

actionButton.addEventListener('mouseover', stopAutoSlide);
actionButton.addEventListener('mouseout', startAutoSlide);

actionButton2.addEventListener('mouseover', stopAutoSlide);
actionButton2.addEventListener('mouseout', startAutoSlide);

