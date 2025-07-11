<template>
  <div>
    <div class="h-100 bg-plum-plate bg-animation">
      <div class="d-flex h-100 justify-content-center align-items-center">
        <b-col md="8" class="mx-auto app-login-box">
          <center>
              <a href="/">
              <img :src="'/images/ministry_logo.png'" width="250px" alt />
              </a>
          </center>
          <div class="modal-dialog w-100 mx-auto">
            <div class="modal-content">
              <div class="modal-body">
                <div class="h5 modal-title text-center">
                  <h4 class="mt-2">
                    <div>Account Email Verification,</div>
                  </h4>
                </div>
                <div v-if="resent" class="alert alert-success" role="alert">
                  A fresh verification link has been sent to your email address.
                </div>
                Before proceeding, please check your email for a verification
                link. If you did not receive the email
                <inertia-link
                  :href="route('verification.send')"
                  class="btn-lg btn btn-link"
                  method="post"
                  as="button"
                  type="button"
                  >click here to request another</inertia-link
                >
              </div>
            </div>
          </div>
          <div class="text-center text-white opacity-8 mt-3">
            Powered by &nbsp;
            <a href="https://edutams.net/" target="_blank"
              ><img
                class="img-fluid"
                src="/images/tams@2x.png"
                alt="logo"
                width="120"
            /></a>
          </div>
        </b-col>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  props: {
    errors: Object,
    resent: Boolean,
  },
  data() {
    return {};
  },
  methods: {},
};
</script>

<style>
</style>
