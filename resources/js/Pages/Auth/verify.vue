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
                  A fresh verification link has been sent to <b class="text-danger">{{ $page.props.auth.user.email }}</b>.
                </div>
                <div v-else>
                  Before proceeding, please check your email <b class="text-danger">{{ $page.props.auth.user.email }}</b> for a verification
                  link. If you did not receive the email
                </div>
                <div class="text-center mt-3">
                  <inertia-link
                    :href="route('verification.send')"
                    class="btn-lg btn btn-success btn-block"
                    method="post"
                    as="button"
                    type="button"
                    >Resend Link</inertia-link
                  >
                </div>
                <div class="mt-2 text-center">
                  <p>Wrong Email? <b class="text-info" style="cursor: pointer;" @click="$bvModal.show('edit-profile')">Change here</b></p>
                </div>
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


    <b-modal id="edit-profile" size="md" hide-footer title="Edit Profile">
      <EditProfile
        :my_modal="this.$bvModal"
        :user="this.$page.props.auth.user"
        @update-user="getUser"
        :data="this.$page.props.auth.user"
        :type="'verify'"
      />
    </b-modal>
  </div>
</template>

<script>
import EditProfile from "./Profile/EditProfile.vue";

export default {
  props: {
    errors: Object,
    resent: String,
  },
  components: {
    EditProfile
  },
  data() {
    return {};
  },
  methods: {
    getUser() {
      this.$inertia.visit(this.route("profile", { user_id: this.$page.props.auth.user.id }));
    },
  }
};
</script>

<style>
</style>
