<template>
  <div class="main-card card">
    <div class="card-body">
      <div class="row">
        <div class="col-md-12 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">School LGA</span>
            </div>
            <select
              class="form-control custom-select"
              v-model="filters.lga"
              @change="getSchool(filters)"
            >
              <!-- v-if="$page.props.auth.user.user_type_id == 1" -->

              <option value="">--Choose LGA--</option>
              <option v-for="lga in lgas" :value="lga.id" :key="lga.id">
                {{ lga.lganame }}
              </option>
            </select>
          </div>
        </div>
        <div
          class="col-md-12 mb-3"
          v-if="$page.props.auth.user.user_type_id == 1"
        >
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">School category</span>
            </div>
            <select
              class="form-control custom-select"
              v-model="filters.school_category"
              @change="getSchool(filters)"
            >
              <option value="">--Choose--</option>
              <option value="public">Public</option>
              <option value="aprivate">A.Private</option>
              <option value="uprivate">U.Private</option>
            </select>
          </div>
        </div>
        <div
          class="col-md-12 mb-3"
          v-if="$page.props.auth.user.user_type_id == 1"
        >
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">School type</span>
            </div>
            <select
              class="form-control custom-select"
              v-model="filters.school_type"
              @change="getSchool(filters)"
            >
              <!-- set_showable(); -->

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

        <div class="col-md-12 mb-3">
          <v-select
            label="school_name"
            v-model="filters.school_id"
            :options="schools"
          ></v-select>
        </div>
      </div>

      <!-- <div class="card-footer">
        <button class="btn btn-alternate" @click="enroll()">Enroll To School</button>
      </div> -->
    </div>
    <div class="d-block text-right card-footer col-md-12">
      <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
        Cancel
      </button>
      <button type="submit" class="btn btn-primary btn-sm" @click="enroll()">
        Enroll To School
      </button>
    </div>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import VueMask from "v-mask";
import ImageUpload from "@/Layout/Components/ImageUpload";
import vSelect from "vue-select";
export default {
  //   props: {
  //     my_modal: Object,
  //     session_id:Number
  //   },
  props: ["my_modal", "current"],
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    VueMask,
    ImageUpload,
    "v-select": vSelect,
  },
  data() {
    return {
      loading: false,
      filters: {},
      lgas: {},
      school_type: {},
      school_category: {},
      schools: {},
    };
  },
  methods: {
    closeMe() {
      this.my_modal.hide("enroll");
    },
    fetchMoestLgas() {
      let url = this.route("api.get_moest_lga");
      axios.get(url).then((res) => {
        this.lgas = res.data;
      });
    },

    getSchoolType() {
      var url = this.route("core.structure.school.type");
      axios
        .get(url)
        .then((res) => {
          this.school_type = res.data.data;
        })
        .catch((err) => {});
    },
    enroll() {
      //   return console.log(this.current, this.filters);
      this.$swal({
        icon: "info",
        title: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios
            .post(this.route("ogun_teach.admin.enrol_teacher"), {
              id: this.current,
              school_id: this.filters.school_id.id,
            })
            .then((res) => {
              toastr.success("Action successful");
              this.$emit("enrolled");
              // this.prospective_teachers = res.data.prospective_teachers;
            })
            .catch((err) => {
              toastr.error(err.response.data.message);
            })
            .finally(() => {
              this.loading = false;
              this.closeMe();
            });
        } else {
          this.loading = false;
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    getSchool(filters = null) {
      if (
        this.filters.lga &&
        this.filters.school_category &&
        this.filters.school_type
      ) {
        this.loading = true;
        let uri = this.route("ogun_teach.school_get");
        axios
          .post(uri, { filters: filters })
          .then((res) => {
            this.schools = res.data.data;
          })
          .catch((err) => {})
          .finally(() => {
            this.loading = false;
          });
      }
    },
  },
  mounted() {
    this.fetchMoestLgas();
    this.getSchoolType();
  },
};
</script>
