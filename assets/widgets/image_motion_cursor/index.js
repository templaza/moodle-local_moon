'use strict';


class ImageMotionCursor {
    // Class properties initialization
    DOM = {el: null, options: []}; // Object to hold DOM elements
    images = []; // Array to store Image objects
    imagesTotal = 0; // Variable to store total number of images
    imgPosition = 0; // Variable to store the position of the upcoming image
    zIndexVal = 1; // z-index value for the upcoming image
    activeImagesCount = 0; // Counter for active images
    isIdle = true; // Flag to check if all images are inactive
    // Mouse distance from the previous trigger, required to show the next image
    threshold = 80;
    // Add a flag to track if the mouse is over an <a> tag
    isMouseOverLink = false;
    mousePos = {x: 0, y: 0}; // current mouse position
    cacheMousePos = {...this.mousePos}; // previous mouse position
    lastMousePos = {...this.mousePos}; // stores the position of the mouse at the time the most recent image was displayed, serving as a reference point for calculating the distance the cursor has moved in subsequent frames
    distance = (x1, y1, x2, y2) => Math.hypot(x2 - x1, y2 - y1);
    lerp = (a, b, n) => (1 - n) * a + n * b;
    // This function will be used to handle both mouse and touch events
    handlePointerMove = (ev) => {
        // If it's a touch event, we'll use the first touch point
        if (ev.touches) {
            this.mousePos = this.getPointerPos(ev.touches[0]);
        } else {
            // If it's a mouse event, proceed as usual
            this.mousePos = this.getPointerPos(ev);
        }
    };

    getPointerPos = ev => {
        let posx = 0;
        let posy = 0;

        // If the event is not provided, use the global window event object.
        if (!ev) ev = window.event;

        // Handle touch events
        if (ev.touches) {
            if (ev.touches.length > 0) { // Check if there are any touches available
                posx = ev.touches[0].pageX;
                posy = ev.touches[0].pageY;
            }
        }
        // Handle mouse events
        else if (ev.pageX || ev.pageY) {
            posx = ev.pageX;
            posy = ev.pageY;
        }
        else if (ev.clientX || ev.clientY) {
            posx = ev.clientX + document.body.scrollLeft + document.documentElement.scrollLeft;
            posy = ev.clientY + document.body.scrollTop + document.documentElement.scrollTop;
        }

        // Return the position.
        return {x: posx, y: posy};
    }

    /**
     * Constructor for the ImageTrail class.
     * Initializes the instance, sets up the DOM elements, creates Image objects for each image element, and starts the rendering loop.
     * @param {HTMLElement} DOM_el - The parent DOM element containing all image elements.
     * @param {Object[]} options - An array of options to customize the ImageTrail behavior.
     */
    constructor(DOM_el, options = []) {
        // Adding an event listener to the window to update mouse position on mousemove event
        window.addEventListener('mousemove', this.handlePointerMove);
        window.addEventListener('touchmove', this.handlePointerMove);
        // Store the reference to the parent DOM element.
        this.DOM.el = DOM_el;
        this.DOM.options = options;

        // Create and store Image objects for each image element found within the parent DOM element.
        this.images = [...this.DOM.el.querySelectorAll('.as-img-motion-item')].map(img => new Image(img));

        // Store the total number of images.
        this.imagesTotal = this.images.length;

        const onPointerMoveEv = () => {
            // Initialize cacheMousePos with the current mousePos values.
            // This is necessary to have a reference point for the initial mouse position.
            this.cacheMousePos = {...this.mousePos};
            // Initiate the rendering loop.
            requestAnimationFrame(() => this.render());
            // Remove this mousemove event listener after it runs once to avoid reinitialization.
            window.removeEventListener('mousemove', onPointerMoveEv);
            window.removeEventListener('touchmove', onPointerMoveEv);
        };

        const onCheckMouseOverLink = (event) => {
            // this.isMouseOverLink = event.target.tagName.toLowerCase() === 'a' || event.target.parentElement.tagName.toLowerCase() === 'a' || event.target.parentElement.parentElement.tagName.toLowerCase() === 'a';
            if (this.DOM.options.img_exclude_effect.length > 0) {
                this.DOM.options.img_exclude_effect.every((element) => {
                    if (element && event.target.classList.contains(element)) {
                        this.isMouseOverLink = true;
                        return false;
                    }
                    this.isMouseOverLink = false;
                    return true;
                });
            }
        }
        // Set up an initial mousemove event listener to run onMouseMoveEv once.
        window.addEventListener('mousemove', onPointerMoveEv);
        window.addEventListener('touchmove', onPointerMoveEv);
        window.addEventListener('mousemove', onCheckMouseOverLink);
        window.addEventListener('touchmove', onCheckMouseOverLink);
    }

    /**
     * The `render` function is the main rendering loop for the `ImageTrail` class, updating images based on mouse movement.
     * It calculates the distance between the current and the last mouse position, then decides whether to show the next image.
     * @returns {void}
     */
    render() {
        // Calculate distance between current mouse position and last recorded mouse position.
        let distance = this.getMouseDistance(this.mousePos, this.lastMousePos);

        // Smoothly interpolate between cached mouse position and current mouse position for smoother visual effects.
        this.cacheMousePos.x = this.lerp(this.cacheMousePos.x || this.mousePos.x, this.mousePos.x, 0.1);
        this.cacheMousePos.y = this.lerp(this.cacheMousePos.y || this.mousePos.y, this.mousePos.y, 0.1);

        // If the calculated distance is greater than the defined threshold, show the next image and update lastMousePos.
        if ( distance > this.threshold ) {
            this.showNextImage();
            this.lastMousePos = this.mousePos;
        }

        // If all images are inactive (isIdle is true) and zIndexVal is not 1, reset zIndexVal to avoid endless incrementation.
        if ( this.isIdle && this.zIndexVal !== 1 ) {
            this.zIndexVal = 1;
        }

        // Request the next animation frame, creating a recursive loop for continuous rendering.
        const renderLoop = () => {
            if (!this.isMouseOverLink) {
                requestAnimationFrame(() => this.render());
            } else {
                requestAnimationFrame(renderLoop);
            }
        };

        // Start the render loop
        renderLoop();
    }

    getMouseDistance = (mousePos, lastMousePos) => {
        return this.distance(mousePos.x, mousePos.y, lastMousePos.x, lastMousePos.y);
    };

    /**
     * The `showNextImage` function is responsible for displaying, animating, and managing the next image in the sequence.
     * It increments the zIndexVal, selects the next image, stops ongoing animations, and defines a series of GSAP animations.
     * @returns {void}
     */
    showNextImage() {
        // Increment zIndexVal for next image.
        ++this.zIndexVal;

        // Select the next image in the sequence, or revert to the first image if at the end of the sequence.
        this.imgPosition = this.imgPosition < this.imagesTotal-1 ? this.imgPosition+1 : 0;

        // Retrieve the Image object for the selected position.
        const img = this.images[this.imgPosition];

        // Stop any ongoing GSAP animations on the target image element to prepare for new animations.
        gsap.killTweensOf(img.DOM.el);

        // Define GSAP timeline.
        img.timeline = gsap.timeline({
            onStart: () => this.onImageActivated(),
            onComplete: () => this.onImageDeactivated()
        })
            .fromTo(img.DOM.el, {
                opacity: 1,
                scale: 0,
                zIndex: this.zIndexVal,
                x: this.cacheMousePos.x - img.rect.width/2 ,
                y: this.cacheMousePos.y - img.rect.height/2
            }, {
                duration: 0.4,
                ease: 'power1',
                scale: 1,
                x: this.mousePos.x - img.rect.width/2,
                y: this.mousePos.y - img.rect.height/2
            }, 0)
            /* Inner image */
            .fromTo(img.DOM.inner, {
                scale: 2.8,
                filter: 'brightness(250%)'
            }, {
                duration: 0.4,
                ease: 'power1',
                scale: 1,
                filter: 'brightness(100%)'
            }, 0)
            /* Inner image */
            // then make it disappear
            .to(img.DOM.el, {
                duration: 0.4,
                ease: 'power2',
                opacity: 0,
                scale: 0.2
            }, 0.45)
    }

    /**
     * onImageActivated function is called when an image's activation (display) animation begins.
     * It increments the activeImagesCount and sets isIdle flag to false.
     * @returns {void}
     */
    onImageActivated = () => {
        // Increment the counter for active images.
        this.activeImagesCount++;

        // Set the isIdle flag to false as there's at least one active image.
        this.isIdle = false;
    }

    /**
     * onImageDeactivated function is called when an image's deactivation (disappearance) animation ends.
     * It decrements the activeImagesCount and sets isIdle flag to true if no images are active.
     * @returns {void}
     */
    onImageDeactivated = () => {
        // Decrement the counter for active images.
        this.activeImagesCount--;

        // If there are no active images, set the isIdle flag to true.
        if (this.activeImagesCount === 0) {
            this.isIdle = true;
        }
    }
}

class Image {
    // Class property initialization with default values.
    // The DOM property holds references to the main and inner elements of the image component.
    DOM = {
        el: null,   // Holds the reference to the main DOM element with class 'as-img-motion-item'.
        inner: null, // Holds the reference to the inner DOM element with class 'as-img-motion-item-inner'.
    };
    // Default style properties for the image, initialized with initial values.
    defaultStyle = {
        scale: 1,   // Scale factor of the image, initialized to 1 (original size).
        x: 0,       // Horizontal position of the image, initialized to 0.
        y: 0,       // Vertical position of the image, initialized to 0.
        opacity: 0  // Opacity of the image, initialized to 0 (completely transparent).
    };
    // Property to hold the animation timeline for the image.
    timeline = null;
    // Holds the bounding rectangle of the image element.
    rect = null;

    /**
     * Constructor for the Image class. Initializes the instance, sets up DOM references, and binds events.
     * @param {HTMLElement} DOM_el - The main DOM element for the image, expected to have a child with class 'as-img-motion-item-inner'.
     */
    constructor(DOM_el) {
        // Assign the provided DOM element to the 'el' property of the 'DOM' object.
        this.DOM.el = DOM_el;
        if (typeof this.DOM.el === 'undefined' || this.DOM.el === null) {
            return;
        }
        // Find and assign the inner element (with class 'as-img-motion-item-inner') to the 'inner' property of the 'DOM' object.
        this.DOM.inner = this.DOM.el.querySelector('.as-img-motion-item-inner');

        // Call the getRect method to calculate and store the size and position of the image element.
        this.getRect();

        // Call the initEvents method to set up event listeners for the image element.
        this.initEvents();
    }

    /**
     * The initEvents method sets up event handlers for the image element, particularly for the window resize event.
     * @returns {void}
     */
    initEvents() {
        // Define the resize method to reset image styles and recalculate its size and position on window resize.
        this.resize = () => {
            // Reset the image styles to default values using GSAP.
            gsap.set(this.DOM.el, this.defaultStyle);

            // Recalculate and update the size and position of the image element.
            this.getRect();
        };

        // Add a window resize event listener that calls the defined resize method to handle image adjustments on window resize.
        window.addEventListener('resize', () => this.resize());
    }

    /**
     * The getRect method calculates and stores the size and position of the image element in the 'rect' property.
     * @returns {void}
     */
    getRect() {
        // Use the getBoundingClientRect method to calculate and assign the size and position of the image element to the 'rect' property.
        this.rect = this.DOM.el.getBoundingClientRect();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.image_motion_cursor').forEach(function(el) {
        const imageMotionCursor = JSON.parse(el.textContent);
        const reveal = document.createElement('div');
        reveal.className = 'pe-none';
        imageMotionCursor.images.forEach((item) => {
            reveal.innerHTML += '<div class="as-img-motion-item"><div class="as-img-motion-item-inner" style="background-image:url('+item.src+')"></div></div>';
        })
        document.body.appendChild(reveal);
        window.addEventListener('load', () => {
            new ImageMotionCursor(reveal, imageMotionCursor.options);
        });
    });
});