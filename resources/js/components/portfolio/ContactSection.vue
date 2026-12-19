<script setup lang="ts">
import { reset, setErrors } from '@formkit/vue';
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';

// true while the message is being sent (stops double clicks)
const sending = ref(false);

// Runs when the Contact form is submitted.
// "data" has the name, email and message the visitor typed.
function sendMessage(data: { name: string; email: string; message: string }) {
    sending.value = true;

    // Send it to MessageController@store
    router.post('/contact', data, {
        preserveScroll: true,
        onFinish: () => (sending.value = false),
        onSuccess: () => reset('contact-form'),
        onError: (errors) => setErrors('contact-form', [], errors),
    });
}
</script>

<template>
    <section id="contact" class="section" aria-labelledby="contact-title">
        <h2 id="contact-title" class="section-title">Contact</h2>
        <div class="section-body contact-body">
            <p>
                Have a project in mind or just want to say hi? Send me a
                message and I'll get back to you.
            </p>

            <FormKit
                id="contact-form"
                type="form"
                :actions="false"
                @submit="sendMessage"
            >
                <FormKit
                    type="text"
                    name="name"
                    label="Name"
                    validation="required|length:0,100"
                />
                <FormKit
                    type="email"
                    name="email"
                    label="Email address"
                    validation="required|email"
                />
                <FormKit
                    type="textarea"
                    name="message"
                    label="Message"
                    validation="required|length:0,2000"
                />
                <FormKit type="submit" label="Send message" :disabled="sending" />
            </FormKit>
        </div>
    </section>
</template>
