<template>
  <form @submit.prevent="createTransfer" enctype="multipart/form-data">
    <div class="main-card card mb-2">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-body">
        <div class="row">
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span
                  class="input-group-text"
                  v-if="getProgrammeLoading == true"
                  ><i class="fa fa-spinner fa-pulse fa-1x"></i
                ></span>
                <span class="input-group-text" v-else>Programmes</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filters.programme_id"
                @change="getClasses(filters.programme_id)"
              >
                <option value="">-- choose type --</option>
                <option
                  v-for="program in my_programmes"
                  :key="program.id"
                  :value="program.id"
                >
                  {{ program.prog_code }}
                </option>
              </select>
            </div>
          </div>
          <div class="col-md-6 mb-2">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text" v-if="getClassesLoading == true"
                  ><i class="fa fa-spinner fa-pulse fa-1x"></i
                ></span>
                <span class="input-group-text" v-else>Class</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="form.class_school_id"
              >
                <option value="">--Select Class--</option>
                <option
                  v-for="cl_sch in class_school"
                  :key="cl_sch.id"
                  :value="cl_sch.id"
                >
                  {{ cl_sch.name }}{{ cl_sch.armname }}
                </option>
              </select>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="d-block text-right card-footer">
      <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
        Cancel
      </button>
      <button type="submit" class="btn btn-primary btn-sm">Edit Class</button>
    </div>
  </form>
</template>
<script>
import VueMask from "v-mask";
import toastr from "toastr";
import ImageUpload from "@/Layout/Components/ImageUpload";
import vSelect from "vue-select";
import VueElementLoading from "vue-element-loading";

export default {
  components: {
    VueMask,
    ImageUpload,
    VueElementLoading,
    "v-select": vSelect,
  },
  props: {
    my_modal: Object,
    user: Object,
  },
  data() {
    return {
      form: this.user,
      selected: {},
      sch_n: "",
      loading: false,
      details: false,
      confirm: false,
      getClassesLoading: false,
      getProgrammeLoading: false,
      searchLoading: false,
      filters: {},
      localGovt: {},
      school_adm_cat: {},
      school_type: {},
      schools: [],
      error_mssg: "",
      school_programmes: [],
      my_programmes: [],
      class_school: [],
      getClassesLoading: false,
      classes_id:""
    };
  },

  methods: {
    createTransfer() {
      this.$swal({
        icon: "warning",
        title: "Edit Transfer Class",
        text: "Are you sure you want to Perform this operation ?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          this.form.transfer_type = "intra";
          let url = this.route("transfer.editTransfer", {
            school_id: this.$page.props.auth.school.id,
          });
          axios
            .post(url, this.form)
            .then((res) => {
              this.loading = false;
              toastr.success("Class edited Successfully");
              this.$emit("transfer-edit");
              this.closeMe();
            })
            .catch((err) => {
              this.loading = false;
              toastr.error("Unable to create student");
            })
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    getClasses(id) {
      this.classes_id = this.user.class_school.class_description[0].class_programme[0].classes_id
      
      this.getClassesLoading = true;
      let url = this.route("api.get_school_class", { programme_id: id, class_id: this.classes_id });
      axios
        .get(url)
        .then((res) => {
          this.class_school = res.data.data;
          this.getClassesLoading = false;
        })
        .catch((err) => {
          this.getClassesLoading = false;
        });
    },


    getSchoolProgrammes(schid) {
      this.getProgrammeLoading = true;
      let url = this.route("api.school_programme", { school_id: schid });
      axios
        .get(url)
        .then((res) => {
          this.my_programmes = res.data.data;
          this.getProgrammeLoading = false;
        })
        .catch((err) => {
          this.getProgrammeLoading = false;
        });
    },

    closeMe() {
      this.my_modal.hide("edit-transfer");
    },
  },
  mounted() {
    this.form.sch_id = this.$page.props.auth.school.id;
    this.filters.programme_id =
      this.form.class_school.class_description[0].class_programme[0].programme[0].id;
    this.form.class_school_id = this.form.class_school.id;
    this.getSchoolProgrammes(this.$page.props.auth.school.id);
    this.getClasses(this.filters.programme_id);
  },
};
</script>
