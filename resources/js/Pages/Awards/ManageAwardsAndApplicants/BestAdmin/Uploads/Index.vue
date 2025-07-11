<template>
  <div class="row">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <div class="col-md-12">
      <div class="card shadow">
        <div class="card-body">
          <div class="alert alert-info" role="alert">
            <h3>
              Kindly scan and attach the following documents to your
              application.
            </h3>
            <ul>
              <li>
                <span class="text-danger">
                  Scanned documents should be in "pdf", "jpg", "jpeg" or "png"
                  format</span
                >
              </li>
              <li>
                <span class="text-danger">
                  CV documents should be in "pdf", "docs" format</span
                >
              </li>
              <li>
                <span class="text-danger">
                  For Credentials uploads, please scan all your credentials into
                  <strong>one</strong> pdf document before upload</span
                >
              </li>
              <li>
                <span class="text-danger">
                  For Publications/Journals uploads, please scan the front and
                  back views of all your Publications/Journals into before
                  upload <strong>one</strong> pdf document</span
                >
              </li>
            </ul>
          </div>
          <div class="row">
            <form @submit.prevent="cvUpload" enctype="multipart/form-data">
              <div class="card ml-4 mb-5">
                <div class="card-body">
                  <span for="formFileLg" class="form-label">Upload CV</span>
                  <span class="text-primary mb-2" v-if="upload_status_checker.cv != null && upload_status_checker.cv_file_name !=null" >( Uploaded )</span>
                  <span class="text-danger mb-2" v-if="upload_status_checker.cv == null && upload_status_checker.cv_file_name ==null">( Not Uploaded )</span>
                  <div class="row">
                    <div class="col-md-9">
                      <input
                        class="form-control form-control-lg"
                        v-on:change="onFileChange"
                        id="formFileLg"
                        type="file"
                        required
                      />
                    </div>
                    <div class="col-md-2 mt-1">
                      <div>
                        <button class="btn btn-outline-success" type="submit">
                          Submit
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </form>

            <form @submit.prevent="uploadTRCN" enctype="multipart/form-data">
              <div class="card ml-5 mb-5">
                <div class="card-body">
                  <span for="formFileLg" class="form-label">
                    Upload TRCN Certification
                  </span>
                  <span class="text-primary mb-2" v-if="upload_status_checker.trc_certificate!=null && upload_status_checker.trc__file_name !=null" >( Uploaded )</span>
                  <span class="text-danger mb-2" v-if="upload_status_checker.trc_certificate==null && upload_status_checker.trc__file_name ==null">( Not Uploaded )</span>
                  <div class="row">
                    <div class="col-md-9">
                      <input
                        class="form-control form-control-lg"
                        v-on:change="onFileChange2"
                        id="formFileLg"
                        type="file"
                        required
                      />
                    </div>
                    <div class="col-md-2 mt-1">
                      <div>
                        <input
                          class="btn btn-outline-success"
                          type="submit"
                          value="Submit"
                        />
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>
          <div class="row">
            <form
              @submit.prevent="uploadCredentials"
              enctype="multipart/form-data"
            >
              <div class="card ml-3 mb-5">
                <div class="card-body">
                  <span for="formFileLg" class="form-label h5">Credentials</span>
                  <span class="text-primary mb-2" v-if="upload_status_checker.credentials!=null && upload_status_checker.credentials_file_name !=null" >( Uploaded )</span>
                  <span class="text-danger mb-2" v-if="upload_status_checker.credentials==null && upload_status_checker.credentials_file_name ==null">( Not Uploaded )</span>
                  <div class="row">
                    <div class="col-md-9">
                      <input
                        class="form-control form-control-lg"
                        v-on:change="onFileChange3"
                        id="formFileLg"
                        type="file"
                        required
                      />
                    </div>
                    <div class="col-md-2 mt-1">
                      <div>
                        <input
                          class="btn btn-outline-success"
                          type="submit"
                          value="Submit"
                        />
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </form>
            <form
              @submit.prevent="uploadCommendations"
              enctype="multipart/form-data"
            >
              <div class="card ml-3 mb-5 ml-5">
                <div class="card-body">
                  <span for="formFileLg" class="form-label h5">
                    Picture of Awards/Commendation Letter and Community Service
                  </span><br>
                    <span class="text-primary mb-2" v-if="upload_status_checker.awards_file_name!=null && upload_status_checker.awards_or_recommendation !=null" >( Uploaded )</span>
                    <span class="text-danger mb-2" v-if="upload_status_checker.awards_file_name==null && upload_status_checker.awards_or_recommendation ==null">( Not Uploaded )</span>
                  <div class="row">
                    <div class="col-md-9">
                      <input
                        class="form-control form-control-lg"
                        v-on:change="onFileChange4"
                        id="formFileLg"
                        type="file"
                        required
                      />
                    </div>
                    <div class="col-md-2 mt-1">
                      <div>
                        <input
                          class="btn btn-outline-success"
                          type="submit"
                          value="Submit"
                        />
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>
          <div class="row m-3">
            <div class="col-md-3"></div>
            <div class="col-md-6">
              <form
                @submit.prevent="uploadPublication"
                enctype="multipart/form-data"
              >
                <div class="card ml-3 mb-5 ml-5">
                  <div class="card-body">
                    <span for="formFileLg" class="form-label h5">
                      Publications/Journals (Front/Back views)
                    </span>
                    <span class="text-primary mb-2" v-if="upload_status_checker.publications!=null && upload_status_checker.publications_file_name !=null" >( Uploaded )</span>
                    <span class="text-danger mb-2" v-if="upload_status_checker.publications==null && upload_status_checker.publications_file_name ==null">( Not Uploaded )</span>
                    <div class="row">
                      <div class="col-md-9">
                        <input
                          class="form-control form-control-lg"
                          v-on:change="onFileChange5"
                          id="formFileLg"
                          type="file"
                          required
                        />
                      </div>
                      <div class="col-md-2 mt-1">
                        <div>
                          <input
                            class="btn btn-outline-success"
                            type="submit"
                            value="Submit"
                          />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </form>
            </div>

            <div class="col-md-3"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
// import CreateRole from "./Partials/Create";
// import EditRole from "./Partials/Edit";
// import AttachPermission from "./Partials/AttachPermission";
// import ViewPermission from "./Partials/ViewPermissions";
import { library } from "@fortawesome/fontawesome-svg-core";
import toastr from "toastr";

import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);
export default {
  components: {
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    // CreateRole,
    // EditRole,
    // ViewPermission,
    // AttachPermission,
  },

  data() {
    return {
      loading: false,
      APloading: false,
      // selected_role: Object,
      // permissions: [],
      // attachPermissions: [],
      // roles: [],
      upload_status_checker:{}
    };
  },

  methods: {
    onFileChange(e) {
      this.filename = "Selected File: " + e.target.files[0].name;
      this.file = e.target.files[0];
    },
    onFileChange2(e) {
      this.filename = "Selected File: " + e.target.files[0].name;
      this.file = e.target.files[0];
    },
    onFileChange3(e) {
      this.filename = "Selected File: " + e.target.files[0].name;
      this.file = e.target.files[0];
    },
    onFileChange4(e) {
      this.filename = "Selected File: " + e.target.files[0].name;
      this.file = e.target.files[0];
    },
    onFileChange5(e) {
      this.filename = "Selected File: " + e.target.files[0].name;
      this.file = e.target.files[0];
    },
    cvUpload(e) {
        this.loading = true
      let formData = new FormData();
      formData.append("file", this.file);

      axios
        .post(this.route("awards.admin.best_admin.uploadCV"), formData, {
          headers: {
            "content-type": "multipart/form-data",
          },
        })
        .then((res) => {
          toastr.success("CV Uploaded Successfully");
          this.check_submission_status()
        })
        .catch((err) => {
          if (err.response.status == 519) {
            return this.$swal(
              "Error",
              "Failed to save data, Award not active for this session",
              "error"
            );
          }
          if (err.response.status == 405) {
            toastr.error(err.response.data);
          } else {
            toastr.error("Unable to  Upload CV");
          }
        })
        .finally(() => this.loading = false);
    },
    uploadTRCN(e) {
        this.loading = true;
      let formData = new FormData();
      formData.append("file", this.file);

      axios
        .post(
          this.route("awards.admin.best_admin.upload_trc_certificate"),
          formData,
          {
            headers: {
              "content-type": "multipart/form-data",
            },
          }
        )
        .then((res) => {
          toastr.success("TRC Certificate Uploaded Successfully");
          this.loading = false;
          this.check_submission_status()
        })
        .catch((err) => {
          if (err.response.status == 519) {
            return this.$swal(
              "Error",
              "Failed to save data, Award not active for this session",
              "error"
            ).finally(() => this.loading = false);

          }
          if (err.response.status == 405) {
            toastr.error(err.response.data);
            this.loading = false;
          } else {
            toastr.error("Unable to  Upload TRC Certificate");
            this.loading = false;
          }
        });
    },
    uploadCredentials(e) {
        this.loading = true
      let formData = new FormData();
      formData.append("file", this.file);

      axios
        .post(
          this.route("awards.admin.best_admin.upload_credential"),
          formData,
          {
            headers: {
              "content-type": "multipart/form-data",
            },
          }
        )
        .then((res) => {
          toastr.success("Credentials Uploaded Successfully");
          this.loading = false;
          this.check_submission_status()
        })
        .catch((err) => {
          if (err.response.status == 519) {
            return this.$swal(
              "Error",
              "Failed to save data, Award not active for this session",
              "error"
            );
          }
          if (err.response.status == 405) {
            toastr.error(err.response.data);
            this.loading = false;
          } else {
            toastr.error("Unable to  Upload Credentials");
            this.loading = false;
          }
        })
        .finally(() => this.loading = false);
    },
    uploadCommendations(e) {
        this.loading = true
      let formData = new FormData();
      formData.append("file", this.file);

      axios
        .post(this.route("awards.admin.best_admin.upload_awards"), formData, {
          headers: {
            "content-type": "multipart/form-data",
          },
        })
        .then((res) => {
          toastr.success("file Uploaded Successfully");
          this.loading = false;
          this.check_submission_status()
        })
        .catch((err) => {
          if (err.response.status == 519) {
            return this.$swal(
              "Error",
              "Failed to save data, Award not active for this session",
              "error"
            );
          }
          if (err.response.status == 405) {
            toastr.error(err.response.data);
            this.loading = false;
          } else {
            toastr.error("Unable to  Upload file");
          }
        })
        .finally(() => this.loading = false);
    },
    uploadPublication(e) {
        this.loading = true
      let formData = new FormData();
      formData.append("file", this.file);

      axios
        .post(
          this.route("awards.admin.best_admin.upload_publication"),
          formData,
          {
            headers: {
              "content-type": "multipart/form-data",
            },
          }
        )
        .then((res) => {
          toastr.success("Publication Uploaded Successfully");
          this.check_submission_status()
        })
        .catch((err) => {
          if (err.response.status == 519) {
            return this.$swal(
              "Error",
              "Failed to save data, Award not active for this session",
              "error"
            );
          }
          if (err.response.status == 405) {
            toastr.error(err.response.data);
          } else {
            toastr.error("Unable to  Upload Publication");
          }
        })
        .finally(() => this.loading = false);
    },
    check_submission_status() {
        let url = this.route('awards.admin.best_admin.check_upload_status');
        axios.get(url)
        .then(res => {
          if(res.status == 200){
            this.upload_status_checker=res.data.data;
          }
        })
    },
  },
  mounted() {
    this.check_submission_status()
  },
};
</script>

<style scoped>
</style>
