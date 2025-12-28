<!-- testimonials start -->
<section style="background: linear-gradient(to right, #5f7d89, #a2b2b9); padding: 50px 0; color: #fff;">
    <div class="container">
    <div class="container">
        <div class="text-center mb-5">
            <h5 style="font-size: 2em; margin-bottom: 10px;">What Our Clients Say</h5>
            <p style="font-style: italic; color: #ffdd57;">
                <strong>Disclaimer:</strong> Results may vary from person to person; it depends on many factors.
            </p>
        </div>
				<br>
				<br>
        <div class="row">
            <div class="col-md-4 testimonial-container">
                <div class="testimonial-box">
                    <img src="./images/test3.jpg" alt="Williamson" class="client-image"><br>
                    <p class="description">
                    I was very worried about my daughter. I am highly grateful to  Psychic Raju Swamy ji, who made a slight change in her name spelling. It worked wonders for her. Today, she is happily married and blessed with a baby. A lot of thanks to USA's best psychic, Psychic Raju Swamy. 
                    </p>
										<img src="./images/google-review.jpg" style="height: 50px;">
                    <h3 class="title">Amelia</h3>
                </div>
            </div>

            <div class="col-md-4 testimonial-container">
                <div class="testimonial-box">
                    <img src="./images/test1.jpg" alt="Kristina" class="client-image"><br>
                    <p class="description">
                    I was very worried about my daughter. Thanks to Psychic Raju Swamy, who made a slight change in her name spelling. This simple adjustment worked wonders for her. Now, she enjoys a happy married life with her husband and is blessed with a beautiful baby.
                    </p>
										<img src="./images/google-review.jpg" style="height: 50px;">
                    <h3 class="title">James</h3>
                </div>
            </div>

            <div class="col-md-4 testimonial-container">
                <div class="testimonial-box">
                    <img src="./images/test2.jpg" alt="Sunil" class="client-image">
                    <p class="description">
                    I had a chance to interact with you yesterday on the phone, and it was truly a wonderful and uplifting experience. Your guidance has helped me build trust in myself and recognize my capabilities. Thank you, Psychic Raju Swamy
                    </p>
										<img src="./images/google-review.jpg" style="height: 50px;">
                    <h3 class="title">Liam</h3>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- testimonials end -->

<!-- CSS styles for additional customization -->
<style>
    .testimonial-box {
        background: #ffffff;
        border-radius: 10px;
        padding: 30px;
        margin-bottom: 30px;
        position: relative;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        transform: translateY(20px);
        opacity: 0;
        animation: fadeInUp 0.9s forwards, fadeInUp 0.9s forwards; /* Animation */
        animation-delay: 1s; /* Delay for the start of the animation */
        animation-iteration-count: infinite; /* Repeat the animation indefinitely */
    }

    .client-image {
        border-radius: 50%;
        width: 100px;
        position: absolute;
        top: -50px;
        left: 50%;
        transform: translateX(-50%);
				border: 4px solid #5f7d89;
    }

    .description {
        font-size: 16px;
        color: #333;
        margin-top: 60px;
    }

    .title {
        text-align: center;
        color: #8b2386;
    }

    @keyframes fadeInUp {
        0% {
            transform: translateY(20px);
            opacity: 1;
        }
        50% {
            transform: translateY(0);
            opacity: 1;
        }
				100% {
            transform: translateY(0);
            opacity: 2;
        }
    }

    /* Animation delay for each testimonial */
    .testimonial-container:nth-child(1) .testimonial-box {
        animation-delay: 1s; /* Adjust delay for the first testimonial */
    }
    .testimonial-container:nth-child(2) .testimonial-box {
        animation-delay: 1.5s; /* Adjust delay for the second testimonial */
    }
    .testimonial-container:nth-child(3) .testimonial-box {
        animation-delay: 2s; /* Adjust delay for the third testimonial */
    }
</style>


