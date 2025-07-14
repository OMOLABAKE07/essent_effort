<template>
    <div class="main-card card">
      <VueElementLoading
        :active="schemeLoading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="row">
        <div class="col-md-12" v-if="content">
          <iframe class="w-100" :src="`https://docs.google.com/viewer?url=${content&&content.content}&embedded=true`"  height="500" frameborder="0" scrolling="auto"></iframe>
        </div>
        <div v-else>No Content Set For This week</div>
      </div>
      <div class="row">
        <div class="col-md-12">
          <form @submit.prevent="setScheme">
            <div class="card-body">
              <div class="row">
                <div class="col-sm-12 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Week</span>
                    </div>
                    <input
                      type="text"
                      class="form-control"
                      v-model="schemes.week_name"
                      disabled
                    />
                  </div>
                </div>
                <div class="col-sm-12 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Topic</span>
                    </div>
                    <textarea
                      class="form-control"
                      v-model="schemes.topic"
                    ></textarea>
                  </div>
                </div>
                <div class="col-sm-12 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Subtopic</span>
                    </div>
                    <textarea
                      class="form-control"
                      v-model="schemes.subtopic"
                    ></textarea>
                  </div>
                </div>

                <div class="col-sm-12 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Starter</span>
                    </div>
                    <textarea
                      class="form-control"
                      v-model="schemes.starter"
                    ></textarea>
                  </div>
                </div>

                <div class="col-sm-12 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Learning Objectives</span>
                    </div>
                    <textarea
                      class="form-control"
                      v-model="schemes.learning_objective"
                    ></textarea>
                  </div>
                </div>

                <div class="col-sm-12 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Teacher's Activivty</span>
                    </div>
                    <textarea
                      class="form-control"
                      v-model="schemes.teacher_activity"
                    ></textarea>
                  </div>
                </div>

                <div class="col-sm-12 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Learner's Activity</span>
                    </div>
                    <textarea
                      class="form-control"
                      v-model="schemes.learner_activity"
                    ></textarea>
                  </div>
                </div>

                <div class="col-sm-12 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Practical Approach</span>
                    </div>
                    <textarea
                      class="form-control"
                      v-model="schemes.practical_approach"
                    ></textarea>
                  </div>
                </div>

                <div class="col-sm-12 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Evaluation /Assessment</span>
                    </div>
                    <textarea
                      class="form-control"
                      v-model="schemes.evaluation"
                    ></textarea>
                  </div>
                </div>

                <div class="col-sm-12 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text"
                        >Instructional Resources And References</span
                      >
                    </div>
                    <textarea
                      class="form-control"
                      v-model="schemes.instructional_resources"
                    ></textarea>
                  </div>
                </div>

                <div class="col-sm-12 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Teaching Note</span>
                    </div>
                    <textarea
                      class="form-control"
                      v-model="schemes.teaching_note"
                    ></textarea>
                  </div>
                </div>

                <div class="col-md-12 col-12">
                  <div class="alert alert-info text-center">
                    <b
                      >Endeavor to input the Youtube's video link (e.g
                      "https://www.youtube.com/watch?v=BPPuqDjtN9Y")</b
                    >
                  </div>
                </div>
                <div class="col-sm-12 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Resource Links</span>
                    </div>
                    <textarea
                      @change="validateYoutubeLinks"
                      class="form-control"
                      v-model="schemes.resource_links"
                    ></textarea>
                  </div>
                  <p class="text-danger" v-if="message">{{ message }}</p>
                </div>
              </div>
            </div>
            <div class="d-block text-right card-footer">
              <button
                type="button"
                class="mr-2 btn btn-link btn-sm"
                @click="closeMe"
              >
                Cancel
              </button>
              <button
                :disabled="message != ''"
                type="submit"
                class="btn btn-primary btn-sm"
              >
                Map Scheme
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </template>

    <script>
  import Main from "@/Layout/Wrappers/baseLayout";
  import PageTitle from "@/Layout/Components/PageTitle";
  import VueElementLoading from "vue-element-loading";
  import toastr from "toastr";
  import swal from "sweetalert";
  import { library } from "@fortawesome/fontawesome-svg-core";
  import VuePerfectScrollbar from "vue-perfect-scrollbar";
  import Spinner from "vue-spinkit";
  import {
    faTrashAlt,
    faCheck,
    faCalendarAlt,
    faAngleDown,
    faAngleUp,
    faTh,
    faQrcode,
  } from "@fortawesome/free-solid-svg-icons";
  import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

  library.add(
    faTrashAlt,
    faCheck,
    faAngleDown,
    faAngleUp,
    faTh,
    faCalendarAlt,
    faQrcode
  );

  export default {
    props: {
      my_modal: Object,
      scheme: Object,
      filter: Object,
    //   getScheme:Function
    },
    components: {
      PageTitle,
      VuePerfectScrollbar,
      "font-awesome-icon": FontAwesomeIcon,
      Spinner,
      VueElementLoading,
    },
    metaInfo() {
      return {
        title: "Edit Content",
      };
    },
    layout: (h, page) => h(Main, [page]),
    data() {
      return {
        schemeLoading: false,
        loading: false,
        schemes: this.scheme,
        message: "",
        content:{},
        filter:this.filter
      };
    },

    methods: {
      //func to save scheme of work
      setScheme(filters = null, url = false) {
        this.schemeLoading = true;
        let uri = url
          ? url
          : this.route("digital_content.upload_report.map_scheme_for_content");
        axios
          .post(uri, { filters: this.filter, schemes: this.schemes })
          .then((res) => {
            toastr["success"](
              res.data.message,
              "Success"
            );
            this.$emit("scheme-set");
            this.closeMe();
          })
          .catch((err) => {
            swal("Error", "An error occured. Please, try again", "error");
          })
          .finally(() => {
            this.schemeLoading = false;
          });
      },
      closeMe() {
        this.$bvModal.hide("set-scheme");
      },
      validateYoutubeLinks() {
        this.message = "";
        var youtubeUrlPattern =
          /^https?:\/\/(?:www\.)?youtube\.com\/watch\?v=([a-zA-Z0-9_-]{11})/;
        var textareaInput = this.schemes.resource_links;

        // Check if the input value matches the YouTube URL pattern
        if (youtubeUrlPattern.test(textareaInput)) {
          // Input is a valid YouTube link
          return true;
        } else {
          // Input is not a valid YouTube link
          this.message = "Please enter a valid YouTube link";
          return false;
        }
      },
      getScheme(){

      }
    //   getContentForScheme(scheme_id) {
    //     let uri = this.route("digital_class.scheme_of_work.get_content_for_scheme",scheme_id);
    //     axios
    //       .get(uri)
    //       .then((res) => {
    //         this.content = res.data.data;
    //       })
    //       .catch((err) => {
    //       })
    //       .finally(() => {
    //         this.schemeLoading = false;
    //       });
    //   },
    },
    mounted() {
    //   if (this.schemes) {
    //       this.getContentForScheme(this.schemes.id);
    //   }
    },
  };
  </script>
    <style scoped></style>
