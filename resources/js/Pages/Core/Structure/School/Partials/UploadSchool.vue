<template>
  <div>
    <div
      class="main-card card"
      v-if="has_permission('core.structure.school.create')"
    >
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
          @submit.prevent="uploadExcel"
          enctype="multipart/form-data"
        >
          <h4 class="text-center mb-2">Step 1</h4>
          <h5>Select</h5>
          <div class="border-bottom py-4">
            <div class="row">
              <div class="col-md-4 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <!-- <span class="input-group-text" v-if="lgaLoading == true">
                                    <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                    </span> -->
                    <span class="input-group-text">School L.G.A</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="form.state_lga_id"
                  >
                    <option value="">-- choose --</option>
                    <option v-for="lga in lgas" :key="lga.id" :value="lga.id">
                      {{ lga.lganame }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-4 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">School Category</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="form.school_category"
                  >
                    <option value="">-- choose --</option>
                    <option value="public">Public</option>
                    <option value="aprivate">A.Private</option>
                    <option value="uprivate">U.Private</option>
                  </select>
                </div>
              </div>
              <div class="col-md-4 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">School Type</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="form.school_type_id"
                  >
                    <option value="">-- choose --</option>
                    <option
                      :value="sch_type.id"
                      v-for="sch_type in school_type"
                      :key="sch_type.id"
                    >
                      {{ sch_type.type }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-4 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">School Admission Type</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="form.school_admission_category_id"
                  >
                    <option value="">-- choose --</option>
                    <option
                      :value="sch_cat.id"
                      v-for="sch_cat in school_adm_cat"
                      :key="sch_cat.id"
                    >
                      {{ sch_cat.school_category }}
                    </option>
                  </select>
                </div>
              </div>
            </div>
          </div>
          <div class="mt-3">
            <div class="row border-bottom">
              <div class="text-center p-3 col-md-6 border-right">
                <h4 class="">Step 2</h4>
                <div class="py-2">
                  <button
                    type="button"
                    class="btn btn-success"
                    @click.prevent="downloadCsv"
                    :disabled="
                      !form.state_lga_id ||
                      !form.school_category ||
                      !form.school_type_id ||
                      !form.school_admission_category_id
                    "
                  >
                    <i class="fa fa-download mr-2"></i>
                    Download school template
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
                <h4 class="">Step 3</h4>
                <div class="py-2">
                  <button class="btn btn-info" @click.prevent="selectFile">
                    <i class="fa fa-upload mr-2"></i>
                    Upload school data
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
              <button class="btn text-warning">Cancel</button>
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
    <div class="alert alert-danger" v-else>
      <p>You do not have permission for this</p>
    </div>
  </div>
</template>
<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
import vSelect from "vue-select";

export default {
  props: ["my_modal", "lgas", "school_adm_cat", "school_type"],
  components: {
    VueElementLoading,
    "v-select": vSelect,
  },
  data() {
    return {
      form: {},
      sch_n: "",
      sts: false,
      upload_stats: false,
      loading: false,
      fileName: "",
      fileExt: "",
      fileType: "",
      file: "",
      errors: [],
      filters: {},
      sts: false,
    };
  },
  methods: {
    downloadCsv() {
      axios({
        url: this.route("core.structure.school.downloadCsv"),
        method: "post",
        data: {
          form: this.form,
        },
        responseType: "blob",
      }).then((response) => {
        var fileURL = window.URL.createObjectURL(new Blob([response.data]));
        var fileLink = document.createElement("a");

        fileLink.href = fileURL;
        fileLink.setAttribute("download", "school_file.xlsx");
        document.body.appendChild(fileLink);

        fileLink.click();
      });
    },
    uploadExcel() {
      this.loading = true;
      let payload = {
        fileData: this.file,
      };
      axios({
        url: this.route("core.structure.school.uploadMultipleSchool"),
        method: "post",
        data: payload,
      })
        .then((response) => {
          this.loading = false;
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
              case 204:
                this.$swal({
                  icon: "error",
                  title: "Error...",
                  html: "Unable to upload.Check uploaded excel file to make sure one of the schools details is not left empty!",
                });
                break;
              default:
                this.$emit("multiple-teacher-created");
                this.$emit("school_uploaded");
                toastr.success("School uploaded Successfully");
                this.closeMe();
                break;
            }
          }
        })
        .catch((err) => {
          //handle error
          this.loading = false;

          if (err.response.data.message) {
            swal("Error", err.response.data.message, "error");
          } else {
            this.$swal("Error", err.response.data[0]["error"], "error");
          }
        });
    },
    onFileChange(e) {
      const file = e.target.files[0];
      const splittedFileType = file.type.split("/")[0];
      const splittedFileExt = file.type.split("/")[1];
      this.fileType = splittedFileType;
      this.fileExt = splittedFileExt;
      this.fileName = file.name;

      /////function to convert to base64
      let reader = new FileReader();
      reader.onloadend = (e) => {
        let photo = e.target;
        this.file = photo.result;
      };
      reader.readAsDataURL(file);
    },
    selectFile() {
      const elem = this.$refs.myFile;
      elem.click();
    },
    closeMe() {
      this.my_modal.hide("upload-school");
    },
  },
  mounted() {},
};
</script>
