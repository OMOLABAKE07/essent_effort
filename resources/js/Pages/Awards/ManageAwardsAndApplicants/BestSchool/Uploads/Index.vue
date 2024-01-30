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
                  For School Prospectus/Magazine uploads, please scan all your
                  School Prospectus/Magazine (Front/Back) into
                  <strong>ONE</strong> pdf document before upload</span
                >
              </li>
              <li>
                <span class="text-danger">
                  For Publications/Journals uploads, please snap all your
                  Infrastructural Facilities and save it as
                  <strong>ONE</strong> pdf document before upload</span
                >
              </li>
            </ul>
          </div>
          <div class="row">
            <form @submit.prevent="historyUpload" enctype="multipart/form-data">
              <div class="card ml-4 mb-5">
                <div class="card-body">
                  <span for="formFileLg" class="form-label h5">
                    Brief School History
                  </span>
                  <span class="text-primary mb-2" v-if="upload_status_checker.history!=null && upload_status_checker.history_file_name !=null" >( Uploaded )</span>
                  <span class="text-danger mb-2" v-if="upload_status_checker.history==null && upload_status_checker.history_file_name ==null">( Not Uploaded )</span>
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

            <form @submit.prevent="uploadAward" enctype="multipart/form-data">
              <div class="card ml-5 mb-5">
                <div class="card-body">
                  <span for="formFileLg" class="form-label h5">
                    Upload picture of awards/commendation letter
                  </span>
                  <span class="text-primary mb-2" v-if="upload_status_checker.awards_file_name!=null && upload_status_checker.awards_or_recommendation !=null" >( Uploaded )</span>
                  <span class="text-danger mb-2" v-if="upload_status_checker.awards_file_name==null && upload_status_checker.awards_or_recommendation ==null">( Not Uploaded )</span>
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
              @submit.prevent="uploadProspectus"
              enctype="multipart/form-data"
            >
              <div class="card ml-3 mb-5">
                <div class="card-body">
                  <span for="formFileLg" class="form-label h5">
                    Sch. Prospectus/Magazine (Front/Back)
                  </span>
                  <span class="text-primary mb-2" v-if="upload_status_checker.prospectus!=null && upload_status_checker.prospectus_file_name !=null" >( Uploaded )</span>
                  <span class="text-danger mb-2" v-if="upload_status_checker.prospectus==null && upload_status_checker.prospectus_file_name ==null">( Not Uploaded )</span>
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
              @submit.prevent="uploadInfrastructure"
              enctype="multipart/form-data"
            >
              <div class="card ml-3 mb-5 ml-5">
                <div class="card-body">
                  <span for="formFileLg" class="form-label h5">
                    Infrastructural Facilities e.g. Admin block etc
                  </span> 
                  <span class="text-primary mb-2" v-if="upload_status_checker.infrastructure!='' && upload_status_checker.infrastructure_file_name !=null" >( Uploaded )</span>
                  <span class="text-danger mb-2" v-if="upload_status_checker.infrastructure=='' && upload_status_checker.infrastructure_file_name ==null">( Not Uploaded )</span>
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
            <div class="col-md-6">
              <form
                @submit.prevent="uploadStaffList"
                enctype="multipart/form-data"
              >
                <div class="card mb-5">
                  <div class="card-body">
                    <span for="formFileLg" class="form-label h5">
                      Staff list reflecting work load
                    </span>
                    <span class="text-primary mb-2" v-if="upload_status_checker.staff_list!='' && upload_status_checker.staff_list_file_name !=null" >( Uploaded )</span>
                    <span class="text-danger mb-2" v-if="upload_status_checker.staff_list=='' && upload_status_checker.staff_list_file_name ==null">( Not Uploaded )</span>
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
            <div class="col-md-6">
              <form
                @submit.prevent="uploadTimeTable"
                enctype="multipart/form-data"
              >
                <div class="card">
                  <div class="card-body">
                    <span for="formFileLg" class="form-label h5">
                      General School Time table
                    </span>
                    <span class="text-primary mb-2" v-if="upload_status_checker.time_table_file_name!=null && upload_status_checker.time_table !=''" >( Uploaded )</span>
                    <span class="text-danger mb-2" v-if="upload_status_checker.time_table_file_name==null && upload_status_checker.time_table ==''">( Not Uploaded )</span>
                    <div class="row">
                      <div class="col-md-9">
                        <input
                          class="form-control form-control-lg"
                          v-on:change="onFileChange6"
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
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import CreateRole from "./Partials/Create";
import EditRole from "./Partials/Edit";
import AttachPermission from "./Partials/AttachPermission";
import ViewPermission from "./Partials/ViewPermissions";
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
    CreateRole,
    EditRole,
    ViewPermission,
    AttachPermission,
  },

  data() {
    return {
      loading: false,
      APloading: false,
      // selected_role: Object,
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
    onFileChange6(e) {
      this.filename = "Selected File: " + e.target.files[0].name;
      this.file = e.target.files[0];
    },
    historyUpload(e) {
      let formData = new FormData();
      formData.append("file", this.file);
      this.loading = true;
      axios
        .post(this.route("awards.admin.best_school.historyUpload"), formData, {
          headers: {
            "content-type": "multipart/form-data",
          },
        })
        .then((res) => {
          toastr.success("Brief History Uploaded Successfully");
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
            toastr.error("Unable to  Upload file");
          }
        })
        .finally(() => (this.loading = false));
    },
    uploadAward(e) {
      let formData = new FormData();
      formData.append("file", this.file);
      this.loading = true;
      axios
        .post(this.route("awards.admin.best_school.uploadAward"), formData, {
          headers: {
            "content-type": "multipart/form-data",
          },
        })
        .then((res) => {
          toastr.success("File Uploaded Successfully");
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
            toastr.error("Unable to  Upload File");
          }
        })
        .finally(() => (this.loading = false));
    },
    uploadProspectus(e) {
      let formData = new FormData();
      formData.append("file", this.file);
      this.loading = true;
      axios
        .post(
          this.route("awards.admin.best_school.uploadProspectus"),
          formData,
          {
            headers: {
              "content-type": "multipart/form-data",
            },
          }
        )
        .then((res) => {
          toastr.success("File Uploaded Successfully");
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
            toastr.error("Unable to  Upload file");
          }
        })
        .finally(() => (this.loading = false));
    },
    uploadInfrastructure(e) {
      let formData = new FormData();
      formData.append("file", this.file);
      this.loading = true;
      axios
        .post(
          this.route("awards.admin.best_school.uploadInfrastructure"),
          formData,
          {
            headers: {
              "content-type": "multipart/form-data",
            },
          }
        )
        .then((res) => {
          toastr.success("file Uploaded Successfully");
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
            toastr.error("Unable to  Upload file");
          }
        })
        .finally(() => (this.loading = false));
    },
    uploadStaffList(e) {
      let formData = new FormData();
      formData.append("file", this.file);
      this.loading = true;
      axios
        .post(
          this.route("awards.admin.best_school.uploadStaffList"),
          formData,
          {
            headers: {
              "content-type": "multipart/form-data",
            },
          }
        )
        .then((res) => {
          toastr.success("Staff list Uploaded Successfully");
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
            toastr.error("Unable to  Upload Staff list");
          }
        })
        .finally(() => (this.loading = false));
    },
    uploadTimeTable(e) {
      let formData = new FormData();
      formData.append("file", this.file);
      this.loading = true;
      axios
        .post(
          this.route("awards.admin.best_school.uploadTimeTable"),
          formData,
          {
            headers: {
              "content-type": "multipart/form-data",
            },
          }
        )
        .then((res) => {
          toastr.success("Time table Uploaded Successfully");
          this.check_submission_status();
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
            toastr.error("Unable to  Upload time table");
          }
        })
        .finally(() => (this.loading = false));
    },
    check_submission_status() {
        let url = this.route('awards.admin.best_school.check_upload_status');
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
