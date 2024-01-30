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
                <div class=" text-center">
                  <h4 class="mt-2">
                    <div><h1 class="display-1">404</h1></div>
                    <div><h2 class="text-danger">Certificate verification error</h2></div>
                  </h4>
                </div>
                <p class="text-danger">Your School Certificate could not be verified. Please ensure that your school code is valid and that you have downloaded your school certiticate from your portal.</p>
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
