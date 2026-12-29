<template>
    <section id="contact" class="contact">

            <h2>Contact Me</h2>

            <p class="contact-intro">
                Have a question or want to connect?
                Feel free to leave a message!
            </p>

            <form class="contact-form" @submit.prevent>

                <!-- NAME AND EMAIL -->
                <div class="form-row">

                    <div class="form-group">
                        <label for="name">Full Name</label>

                        <input type="text"
                               id="name"
                               placeholder="Enter your name"
                               autocomplete="name"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>

                        <input type="email"
                               id="email"
                               placeholder="Enter your email"
                               autocomplete="email"
                               required>
                    </div>

                </div>

                <!-- SUBJECT -->
                <div class="form-group">

                    <label for="subject">Subject</label>

                    <input type="text"
                           id="subject"
                           placeholder="What is your message about?"
                           required>

                </div>

                <!-- MESSAGE -->
                <div class="form-group">

                    <label for="message">Message</label>

                    <textarea id="message"
                              rows="6"
                              placeholder="Write your message here..."
                              required></textarea>

                </div>

                <!-- SEND BUTTON -->
                <button type="submit" class="send-button">
                    Send Message
                </button>

                <p class="form-note">
                    Demo only: This form does not send messages yet.
                </p>

            </form>

        </section>
</template>
