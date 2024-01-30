<template>
  <div>
    <div class="main-card mb-4 card">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-header">
        <i class="header-icon pe-7s-video icon-gradient bg-plum-plate"></i>Live
        Class
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-4">
            <img :src="'/images/liveClass.jpg'" style="width: 350px" />
          </div>
          <div class="col-md-8">
            <div class="block block-rounded block-fx-shadow">
              <div class="block-content">
                <h6 style="line-height: 1.6">
                  The Live Class module makes use of the Google Meet Plugin.
                  This therefore will require you generate a one-time link from
                  google meet to organize a live class. Kindly follow the simple
                  steps below to do that 👇:
                </h6>
                <br />
                <ol style="font-size: 14px">
                  <li>
                    Click
                    <a
                      href="https://meet.google.com"
                      onclick="window.open('https://meet.google.com','popup','width=600,height=600'); return false;"
                    >
                      <strong><u>Here</u></strong></a
                    >
                    to visit google meet.
                  </li>
                  <br />
                  <li>
                    On the window that appears , click <b>Start Meeting</b>. You
                    will be redirected to the 'Sign In' page to login to google
                    meet.
                    <i
                      >(You can skip this step if you aleady have a google meet
                      account)</i
                    >
                  </li>
                  <br />
                  <li>
                    Once you are logged in successfully, click
                    <b>New Meeting</b>
                  </li>
                  <br />
                  <li>
                    Then select <b>Get Meeting Link</b> from the options that
                    pops up
                  </li>
                  <br />
                  <li>
                    Copy the generated link and paste it in the input field
                    below:
                  </li>
                  <br /><br />
                  <form
                    class="ng-pristine ng-valid"
                    @submit.prevent="createMeetingLink"
                  >
                    <li>
                      <div class="form-group col-md-6">
                        <div class="input-group">
                          <div class="input-group-prepend">
                            <span class="input-group-text"> Meeting Link </span>
                          </div>
                          <input
                            type="url"
                            class="form-control"
                            placeholder="Enter link here"
                            name="link"
                            required
                            v-model="form.link"
                          />
                          <!-- @keyup="isDisable" -->
                        </div>
                      </div>
                    </li>
                    <li>
                      Click
                      <button type="submit" class="btn btn-alternate">
                        <i class="pe-7s-video"></i> Save
                      </button>
                      <!-- :disabled="disable" -->
                    </li>
                  </form>
                </ol>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
  
  <script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import { Inertia } from "@inertiajs/inertia";

export default {
  components: {
    VueElementLoading,
  },

  data() {
    return {
      loading: false,
      subschid: this.$cookies.get("current_sub_school"),
      disable: true,
      form: new Form({
        link: "",
        id: this.$page.props.auth.user.id,
      }),
    };
  },
  methods: {
    createMeetingLink() {
      this.loading = true;
      this.form
        .post(this.route("digital_class.live_class.create"))
        .then(({ data }) => {
          this.loading = false;
          toastr["success"](
            "Meeting Link generated successfully",
            "Success"
          );
          this.$inertia.reload(this.route("digital_class.live_class.index"));
          this.$emit("meeting-Created");
        })
        .catch((err) => {
          this.$swal("Error", "Meeting Link not saved", "error");
        })
        .finally(() => this.loading = false);
    },
    isDisable() {
      if (this.form.link.length > 0) {
        this.disable = false;
      } else {
        this.disable = true;
      }
    },
  },
};
</script>
  
  <style scoped>
</style>