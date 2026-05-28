document.addEventListener('DOMContentLoaded', () => {

    const lightbox = document.getElementById('lightbox');

    const lightboxImg = document.getElementById('lightbox-img');

    const closeBtn = document.querySelector('.close');

    /* CLICK IMAGE */

    document.addEventListener('click', function(e){

        if(e.target.matches('.portfolio-item img')){

            lightbox.style.display = 'flex';

            lightboxImg.src = e.target.src;

        }

    });

    /* CLOSE BUTTON */

    closeBtn.addEventListener('click', () => {

        lightbox.style.display = 'none';

    });

    /* CLICK OUTSIDE */

    lightbox.addEventListener('click', (e) => {

        if(e.target !== lightboxImg){

            lightbox.style.display = 'none';

        }

    });

});