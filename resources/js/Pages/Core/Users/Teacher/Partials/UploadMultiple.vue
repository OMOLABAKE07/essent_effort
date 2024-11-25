<template>
  <div>
    <div class="main-card card">
      <div class="card-body">
        <div
          v-if="errors.length"
          class="alert alert-danger alert-dismissible col-md-12"
        >
          <button type="button" class="close" data-dismiss="alert">
            &times;
          </button>
          <div class="alert alert-danger shadow-sm">
            <ul>
              <li v-for="(err, i) in errors" :key="i">{{ err.error }}</li>
            </ul>
          </div>
        </div>
        <VueElementLoading
          :active="loading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <form
          action=""
          @submit.prevent="uploadTeachersData"
          enctype="multipart/form-data"
        >
          <div v-if="this.$page.props.auth.user.user_type_id == 1">
            <h4 class="text-center mb-2">Step 1</h4>
            <h5>Select a school</h5>
          </div>
          <div
            class="border-bottom py-4"
            v-if="this.$page.props.auth.user.user_type_id == 1"
          >
            <div class="row">
              <div class="col-md-4 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">School LGA</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="filters.lga"
                    @change="getSchool(filters)"
                  >
                    <option value="">--Choose LGA--</option>
                    <option v-for="lga in lgas" :value="lga.id" :key="lga.id">
                      {{ lga.lganame }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-4 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">School category</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="filters.categories"
                    @change="getSchool(filters)"
                  >
                    <option value="">--Choose--</option>
                    <option value="public">Public</option>
                    <option value="aprivate">A.Private</option>
                    <option value="uprivate">U.Private</option>
                  </select>
                </div>
              </div>
              <div class="col-md-4 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">School type</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="filters.school_type"
                    @change="getSchool(filters)"
                  >
                    <option value="">--Choose LGA--</option>
                    <option
                      v-for="sch_t in school_type"
                      :value="sch_t.id"
                      :key="sch_t.id"
                    >
                      {{ sch_t.type }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-8 mb-2">
                <v-select
                  label="school_name"
                  v-model="filters.school_id"
                  :options="schools"
                  @input="showSchoolInfo(filters)"
                ></v-select>
              </div>
            </div>
            <div>
              <div
                class="alert alert-info shadow-sm p-4 shadow-sm my-3"
                v-if="sch_n"
              >
                Selected school:
                <b style="text-transform: capitalize">{{ sch_n }}</b>
              </div>
            </div>
          </div>
          <div class="mt-3">
            <div class="row border-bottom">
              <div class="text-center p-3 col-md-6 border-right">
                <h4 class="">
                  Step
                  <span v-if="this.$page.props.auth.user.user_type_id == 1">
                    2
                  </span>
                  <span v-else>1</span>
                </h4>
                <div class="py-2">
                  <button
                    type="button"
                    class="btn btn-success"
                    @click.prevent="downloadTeachersTemplate"
                    :disabled="!this.form.school_id"
                  >
                    <i class="fa fa-download mr-2"></i>
                    Download teachers template
                  </button>
                </div>
              </div>
              <div class="text-center p-3 col-md-6">
                <div class="custom-file" style="display: none !important">
                  <input
                    type="file"
                    class="custom-file-input"
                    id="inputGroupFile01"
                    aria-describedby="inputGroupFileAddon01"
                    @change="onFileChange"
                    :accept="fileType"
                    ref="myFile"
                  />
                  <label
                    class="custom-file-label"
                    for="inputGroupFile01"
                  ></label>
                </div>
                <h4 class="">
                  Step
                  <span v-if="this.$page.props.auth.user.user_type_id == 1">
                    2
                  </span>
                  <span v-else>2</span>
                </h4>
                <div class="py-2">
                  <button class="btn btn-info" @click.prevent="selectFile">
                    <i class="fa fa-upload mr-2"></i>
                    Upload teachers data
                  </button>
                  <p style="margin-bottom: 2px !important">{{ fileName }}</p>
                  <p
                    class="text-danger text-small"
                    v-if="
                      fileName != '' &&
                      fileExt !==
                        'vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                    "
                  >
                    *Only Excel (.Xslx) files are allowed
                  </p>
                </div>
              </div>
            </div>
            <div class="container py-0 pt-2 text-right">
              <button class="btn text-warning" @click.prevent="closeMe">
                Cancel
              </button>
              <button
                class="btn text-white btn-warning"
                :disabled="
                  fileName == '' ||
                  fileExt !==
                    'vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                "
                type="submit"
              >
                Upload
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>
<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
import vSelect from "vue-select";

export default {
  props: ["my_modal", "school_type"],
  components: {
    VueElementLoading,
    "v-select": vSelect,
  },
  data() {
    return {
      lgas: {},
      form: {
        school_id: this.$page.props.auth.school.id,
      },
      sch_n: "",
      upload_stats: false,
      loading: false,
      fileName: "",
      fileExt: "",
      fileType: "",
      file: "",
      errors: [],
      filters: {},
      sts: false,
      schools: [],
    };
  },
  methods: {
    fetchMoestLgas() {
      let url = this.route("api.get_moest_lga");
      axios.get(url).then((res) => {
        this.lgas = res.data;
      });
    },

    checkSchoolClassDesc(data) {
      let url = this.route("core.users.teachers.check_school_class");
      this.loading = true;
      axios
        .post(url, data)
        .then((res) => {
          this.sch_n = data.name;
          this.form.school_id = data.id;
        })
        .catch((err) => {
          let url = this.route("core.structure.school.manage.class", {
            school_id: data.id,
          });
          this.$swal({
            icon: "error",
            title: "Error...",
            html: "Selected school does'nt have a school class! <p>Click the button below to add</p>",
            showCloseButton: false,
            showCancelButton: false,
            focusConfirm: false,
            confirmButtonText: `<a href="${url}" class="text-white">Add school class</a> `,
            confirmButtonAriaLabel: "Add school class",
          });
          this.sch_n = null;
          this.form.school_id = null;
        })
        .finally(() => {
          this.loading = false;
        });
    },

    downloadTeachersTemplate() {
      this.loading = true;
      axios({
        url: this.route("core.users.teachers.downloadCsv"),
        method: "post",
        data: {
          school_id: this.form.school_id,
        },
        responseType: "blob",
      })
        .then((response) => {
          var fileURL = window.URL.createObjectURL(new Blob([response.data]));
          var fileLink = document.createElement("a");

          fileLink.href = fileURL;
          fileLink.setAttribute("download", "teacher_file.xlsx");
          document.body.appendChild(fileLink);

          fileLink.click();
        })
        .catch(() => {
          toastr.error("Netwrok error, please try again later");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    uploadTeachersData() {
      this.loading = true;
      let form = new FormData();
      form.append("file", this.file);
      axios({
        url: this.route("core.users.teachers.uploadMultipleTeacher"),
        method: "post",
        data: form,
      })
        .then((response) => {
          if (response.status == 205) {
            this.errors = response.data;
            this.$swal({
              icon: "error",
              title: "Error...",
              html: "Invalid data uploaded. ",
            });
          } else {
            switch (response.status) {
              case 202:
                this.errors = response.data;
                this.$swal({
                  icon: "error",
                  title: "Error...",
                  html: "Unable to upload. Duplicate entry detected",
                });
                break;
              default:
                this.$emit("multiple-teacher-created");
                toastr.success("Teachers uploaded Successfully");
                this.closeMe();
                break;
            }
          }
        })
        .catch((err) => {
          if (err.response.data.message) {
            swal("Error", err.response.data.message, "error");
          } else {
            this.$swal("Error", err.response.data.error, "error");
          }
        })
        .finally(() => (this.loading = false));
    },

    onFileChange(e) {
      const file = e.target.files[0];
      const splittedFileType = file.type.split("/")[0];
      const splittedFileExt = file.type.split("/")[1];
      this.fileType = splittedFileType;
      this.fileExt = splittedFileExt;
      this.fileName = file.name;
      this.file = file;
    },

    selectFile() {
      const elem = this.$refs.myFile;
      elem.click();
    },

    closeMe() {
      this.my_modal.hide("upload-teacher");
    },

    getSchool(filters = null) {
      this.loading = true;
      let uri = this.route("core.structure.school.get");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.schools = res.data.data;
        })
        .catch((err) => {
          console.log(err);
        })
        .finally(() => {
          this.loading = false;
        });
    },

    showSchoolInfo(data) {
      this.sch_n = data.school_id.school_name;
      this.form.school_id = data.school_id.id;
    },
  },
  mounted() {
    this.fetchMoestLgas();
  },
};
</script>
