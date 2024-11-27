<template>
  <div class="main-card card">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form
      action=""
      method="post"
      @submit.prevent="updateSchool"
      v-if="has_permission('core.structure.school.update')"
    >
      <div class="row" v-if="form_visibity">
        <div class="col-md-6 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text"> School Name</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.school_name"
              required
            />
          </div>
        </div>
        <div class="col-md-6 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">School Email</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.admin_email"
            />
          </div>
        </div>
        <div class="col-md-6 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Phone Number</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.phone"
              required
            />
          </div>
        </div>
        <div class="col-md-6 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">School Type</span>
            </div>
            <select
              class="form-control custom-select"
              v-model="form.school_type_id"
              :disabled="disable_form"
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
        <div class="col-md-6 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">School Admission Type</span>
            </div>
            <select
              class="form-control custom-select"
              v-model="form.school_admission_category_id"
              :disabled="disable_form"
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

        <div class="col-md-6 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text" v-if="lgaLoading == true">
                <i class="fa fa-spinner fa-pulse fa-1x"></i>
              </span>
              <span class="input-group-text" v-else>School L.G.A</span>
            </div>
            <select
              class="form-control custom-select"
              v-model="form.state_lga_id"
              :disabled="disable_form"
            >
              <option value="">-- choose --</option>
              <option v-for="lga in lgas" :key="lga.id" :value="lga.id">
                {{ lga.lganame }}
              </option>
            </select>
          </div>
        </div>
        <div class="col-md-6 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Status</span>
            </div>
            <select
              class="form-control custom-select"
              v-model="form.status"
              :disabled="disable_form"
            >
              <option value="">-- choose --</option>
              <option :value="'active'">Active</option>
              <option :value="'inactive'">Inactive</option>
            </select>
          </div>
        </div>

        <div class="col-md-6 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">School Category</span>
            </div>
            <select
              class="form-control custom-select"
              v-model="form.school_category"
              :disabled="disable_form"
            >
              <option value="">-- choose --</option>
              <option value="public">Public</option>
              <option value="aprivate">A.Private</option>
              <option value="uprivate">U.Private</option>
            </select>
          </div>
        </div>
        <div class="col-md-12 mb-3" v-if="form.school_category == 'uprivate'">
          <div
            class="row"
            v-if="
              school_defined_class_quot &&
              Object.keys(form.definedQuota).length > 0
            "
          >
            <div
              class="col-md-6 mb-3 mt-1"
              v-for="(definClass, i) in school_defined_class_quot"
              :key="i"
            >
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">{{
                    definClass?.class_name
                  }}</span>
                </div>
                <input
                  class="form-control custom-select"
                  :id="definClass.class_name"
                  v-model="form.definedQuota[definClass.class_name]"
                  required
                  type="number"
                />
              </div>
              <small class="text-danger">{{ errorMsg.definedQuota }}</small>
            </div>
          </div>
        </div>
        <!-- <div class="col-md-12 mb-3" v-if="form.school_category=='private'">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">School Abbreviation</span>
              </div>
              <input
                class="form-control custom-select"
                v-model="form.school_abbreviation"
                required
                type="text"
              />
            </div>
          </div> -->
        <div class="col-md-6 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Address</span>
            </div>
            <textarea v-model="form.sch_addr" class="form-control"> </textarea>
          </div>
        </div>
        <div class="col-md-6 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Is Model ?</span>
            </div>
            <select
              class="form-control custom-select"
              v-model="form.is_model"
              :disabled="disable_form"
            >
              <option value="">-- choose --</option>
              <option value="yes">Yes</option>
              <option value="no">No</option>
            </select>
          </div>
        </div>
        <div class="col-md-6 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Is Flagship ?</span>
            </div>
            <select
              class="form-control custom-select"
              v-model="form.is_special"
              :disabled="disable_form"
            >
              <option value="">-- choose --</option>
              <option value="yes">Yes</option>
              <option value="no">No</option>
            </select>
          </div>
        </div>
        <!-- <div class="divider border"></div> -->

        <div class="col-md-6 mt-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Ward</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.wards"
              placeholder="5"
              required
            />
          </div>
        </div>
        <div class="col-md-6 mt-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">School Location</span>
            </div>
            <select
              name=""
              v-model="form.school_location"
              class="form-control"
              required
            >
              <option value="">Choose Location</option>
              <option value="rural">Rural</option>
              <option value="urban">Urban</option>
            </select>
          </div>
        </div>
        <div class="col-md-6 mt-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Latitude</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.latitude"
              placeholder="81.90454"
              id="lat"
              required
            />
          </div>
        </div>
        <div class="col-md-6 mt-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Longitude</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.longitude"
              placeholder="74.90454"
              id="lng"
              required
            />
          </div>
        </div>
        <div class="col-md-12 mt-3">
          <div class="alert alert-info">
            <div class="row">
              <div class="col-md-10">
                This button automatically helps to generate Longitude and
                Latitude of your SCHOOL LOCATION. Please ensure you are in the
                SCHOOL PREMISE before using this button otherwise CANCEL and do
                it later.
              </div>
              <div class="col-md-2">
                <button
                  class="btn btn-secondary"
                  type="button"
                  @click="geolocate"
                >
                  Get Position
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="d-block text-right card-footer col-md-12">
          <button
            type="button"
            class="mr-2 btn btn-link btn-sm"
            @click="closeMe"
          >
            Cancel
          </button>
          <button type="submit" class="btn btn-primary btn-sm">
            Update School
          </button>
        </div>
      </div>
    </form>
    <div class="alert alert-danger" v-else>
      <p>You do not have permission for this</p>
    </div>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
export default {
  props: {
    my_modal: Object,
    current_school: {},
    disable_form: Boolean,
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
  },
  data() {
    return {
      loading: false,
      form_visibity: true,
      form: {
        school_name: this.current_school.school_name,
        admin_email: this.current_school.school_email,
        phone: this.current_school.school_phone,
        school_type_id: this.current_school.school_type_id,
        school_admission_category_id:
          this.current_school.school_admission_category_id,
        state_lga_id: this.current_school.state_lga_id,
        status: this.current_school.status,
        school_category: this.current_school.school_category,
        school_abbreviation: this.current_school.school_abbreviation,
        sch_addr: this.current_school.sch_addr,
        is_model: this.current_school.is_model,
        is_special: this.current_school.is_special,
        wards: this.current_school.wards,
        longitude: this.current_school.longitude,
        latitude: this.current_school.latitude,
        school_location: this.current_school.school_location,
        definedQuota: {},
      },
      school_type: {},
      lgaLoading: {},
      school_adm_cat: {},
      lgas: {},
      errorMsg: "",
      school_defined_class_quot: {},
    };
  },
  watch: {
    "form.school_type_id"(newValue) {
      if (this.form.school_category === "uprivate") {
        this.getClassForSchoolType();
      }
    },
    "form.school_category"(newValue) {
      if (newValue === "uprivate" && this.form.school_type_id) {
        this.getClassForSchoolType();
      }
    },
  },
  methods: {
    getSchoolType() {
      var url = this.route("core.structure.school.type");
      axios
        .get(url)
        .then((res) => {
          this.school_type = res.data.data;
        })
        .catch((err) => {});
    },
    geolocate: function () {
      navigator.geolocation.getCurrentPosition((position) => {
        document.getElementById("lat").value = position.coords.latitude;
        document.getElementById("lng").value = position.coords.longitude;
        this.form.latitude = position.coords.latitude;
        this.form.longitude = position.coords.longitude;
      });
    },

    closeMe() {
      this.my_modal.hide("edit-school");
    },

    updateSchool() {
      this.loading = true;
      axios
        .put(
          this.route("core.structure.school.update", {
            school_id: this.current_school.schid,
          }),
          this.form
        )
        .then((res) => {
          if (res.data.status) {
            toastr.success("School Updated Successfully");
            this.closeMe();
            this.$emit("school-updated");
          }
        })
        .catch((err) => {
          this.$swal("Error", "Network Issue. Pls try again", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    fetchMoestLgas() {
      this.lgaLoading = true;
      axios
        .get(route("api.get_moest_lga"))
        .then((res) => {
          this.lgas = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.lgaLoading = false;
        });
    },
    getSchoolAdmissionCategory() {
      var url = this.route(
        "core.structure.school.get_school_admission_category"
      );
      axios
        .get(url)
        .then((res) => {
          this.school_adm_cat = res.data.data;
        })
        .catch((err) => {});
    },
    getClassForSchoolType() {
      if (!this.form.school_type_id) return console.log("Select School Type");

      this.loading = true;
      axios
        .post(
          this.route("core.structure.school.get_all_classes_for_school_type"),
          { school_type_id: this.form.school_type_id }
        )
        .then((res) => {
          this.school_defined_class_quot = res.data;
        })
        .catch((err) => {
          console.log(err.response);
        })
        .finally(() => {
          this.loading = false;
        });
    },
  },
  mounted() {
    this.fetchMoestLgas();
    this.getSchoolType();
    this.getClassForSchoolType();
    this.getSchoolAdmissionCategory();

    if (typeof this.current_school.school_defined_class_quota === "string") {
      try {
        const parsedQuota = JSON.parse(
          this.current_school.school_defined_class_quota
        );

        if (typeof parsedQuota === "string" && parsedQuota !== null) {
          this.form.definedQuota = JSON.parse(parsedQuota);
        } else {
          this.form.definedQuota = parsedQuota;
        }
      } catch (e) {
        this.form.definedQuota = null;
      }
    } else {
      this.form.definedQuota = this.current_school.school_defined_class_quota;
    }
  },
};
</script>

<style>
</style>
