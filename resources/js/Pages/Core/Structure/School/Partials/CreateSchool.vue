<template>
  <div class="main-card card">
    <form
      @submit.prevent="createSchool"
      v-if="has_permission('core.structure.school.create')"
    >
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-body">
        <!-- <div class="alert alert-danger" v-if="errorMsg != ''">
          <li v-if="errorMsg.hasOwnProperty('school_abbreviation')">{{errorMsg.school_abbreviation[0]}}</li>
          <h6>{{ errorMsg }}</h6>
        </div> -->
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
            <small class="text-danger">{{ errorMsg.school_name }}</small>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">School Email</span>
              </div>
              <input
                type="email"
                class="form-control"
                v-model="form.school_email"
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
                v-model="form.school_phone"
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
            <small class="text-danger">{{ errorMsg.school_type_id }}</small>
          </div>
          <div class="col-md-6 mb-3">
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
            <small class="text-danger">{{
              errorMsg.school_admission_category_id
            }}</small>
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
              >
                <option value="">-- choose --</option>
                <option v-for="lga in lgas" :key="lga.id" :value="lga.id">
                  {{ lga.lganame }}
                </option>
              </select>
            </div>
            <small class="text-danger">{{ errorMsg.state_lga_id }}</small>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Status</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="form.status"
                required
              >
                <option value="">-- choose --</option>
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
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
                required
              >
                <option value="">-- choose --</option>
                <option value="public">Public</option>
                <option value="aprivate">A.Private</option>
                <option value="uprivate">U.Private</option>
              </select>
            </div>
          </div>
          <div class="col-md-12 mb-3" v-if="form.school_category == 'uprivate'">
            <div class="row" v-if="school_defined_class_quota.length > 0">
              <div
                class="col-md-6 mb-3 mt-1"
                v-for="(definClass, i) in school_defined_class_quota"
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
                    :id="definClass?.class_name"
                    v-model="form.definedQuota[definClass?.class_name]"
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
            <small class="text-danger">{{errorMsg.school_abbreviation}}</small>
          </div> -->

          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Address</span>
              </div>
              <textarea v-model="form.address" class="form-control" required>
              </textarea>
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Is Flagship School ?</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="form.is_model"
                required
              >
                <option value="">-- choose --</option>
                <option value="yes">Yes</option>
                <option value="no">No</option>
              </select>
            </div>
            <small class="text-danger">{{ errorMsg.is_model }}</small>
          </div>
          <div
            class="col-md-12 mb-3"
            v-if="
              form.school_category == 'uprivate' ||
              form.school_category == 'aprivate'
            "
          >
            <div class="border p-2">
              <h6 class="text-info">
                <strong>School Owner Information</strong>
              </h6>
              <div class="row mt-2 mb-3">
                <div class="col-md-3">
                  <ImageUpload @imgData="getDataImg($event)" required />
                </div>
                <div class="col-md-9">
                  <div class="row">
                    <!-- <div class="col-md-12 mt-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Staff (ID) No.</span>
                        </div>
                        <input
                          type="text"
                          class="form-control"
                          v-model="form.staff_id"
                        />
                      </div>
                    </div> -->
                    <div class="col-md-6 mt-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Surname</span>
                        </div>
                        <input
                          type="text"
                          class="form-control"
                          v-model="form.school_owner_lname"
                          required
                        />
                      </div>
                    </div>
                    <div class="col-md-6 mt-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">First Name</span>
                        </div>
                        <input
                          type="text"
                          class="form-control"
                          v-model="form.school_owner_fname"
                          required
                        />
                      </div>
                    </div>
                    <div class="col-md-6 mt-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Other Name</span>
                        </div>
                        <input
                          type="text"
                          class="form-control"
                          v-model="form.school_owner_mname"
                          required
                        />
                      </div>
                    </div>
                    <div class="col-md-6 mt-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Gender</span>
                        </div>
                        <select
                          name=""
                          class="form-control custom-select"
                          required=""
                          v-model="form.school_owner_sex"
                        >
                          <option value="">--Select Gender--</option>
                          <option value="male">Male</option>
                          <option value="female">Female</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6 mt-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Email</span>
                        </div>
                        <input
                          type="email"
                          class="form-control"
                          v-model="form.school_owner_email"
                          required
                        />
                      </div>
                      <small
                        class="text-danger"
                        v-if="errorMsg.school_owner_email"
                        >{{ errorMsg.school_owner_email[0] }}</small
                      >
                    </div>
                    <div class="col-md-6 mt-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Phone</span>
                        </div>
                        <input
                          type="text"
                          class="form-control"
                          v-model="form.school_owner_phone"
                          required
                        />
                      </div>
                      <small
                        class="text-danger"
                        v-if="errorMsg.school_owner_phone"
                        >{{ errorMsg.school_owner_phone[0] }}</small
                      >
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div
            class="col-md-12 mb-3"
            v-if="
              form.school_category == 'uprivate' ||
              form.school_category == 'aprivate'
            "
          >
            <div class="border p-2">
              <h6 class="text-info">
                <strong> School Head Information </strong>
              </h6>
              <div class="row mt-2 mb-3">
                <div class="col-md-3">
                  <ImageUpload @imgData="getDataImg2($event)" required />
                </div>
                <div class="col-md-9">
                  <div class="row">
                    <!-- <div class="col-md-12 mt-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Staff (ID) No.</span>
                        </div>
                        <input
                          type="text"
                          class="form-control"
                          v-model="form.staff_id"
                        />
                      </div>
                    </div> -->
                    <div class="col-md-6 mt-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Surname</span>
                        </div>
                        <input
                          type="text"
                          class="form-control"
                          v-model="form.school_head_lname"
                          required
                        />
                      </div>
                    </div>
                    <div class="col-md-6 mt-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">First Name</span>
                        </div>
                        <input
                          type="text"
                          class="form-control"
                          v-model="form.school_head_fname"
                          required
                        />
                      </div>
                    </div>
                    <div class="col-md-6 mt-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Other Name</span>
                        </div>
                        <input
                          type="text"
                          class="form-control"
                          v-model="form.school_head_mname"
                          required
                        />
                      </div>
                    </div>
                    <div class="col-md-6 mt-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Gender</span>
                        </div>
                        <select
                          name=""
                          class="form-control custom-select"
                          required=""
                          v-model="form.school_head_sex"
                        >
                          <option value="">--Select Gender--</option>
                          <option value="male">Male</option>
                          <option value="female">Female</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6 mt-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Email</span>
                        </div>
                        <input
                          type="email"
                          class="form-control"
                          v-model="form.school_head_email"
                          required
                        />
                      </div>
                      <small
                        class="text-danger"
                        v-if="errorMsg.school_head_email"
                        >{{ errorMsg.school_head_email[0] }}</small
                      >
                    </div>
                    <div class="col-md-6 mt-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Phone</span>
                        </div>
                        <input
                          type="text"
                          class="form-control"
                          v-model="form.school_head_phone"
                          required
                        />
                      </div>
                      <small
                        class="text-danger"
                        v-if="errorMsg.school_head_phone"
                        >{{ errorMsg.school_head_phone[0] }}</small
                      >
                    </div>
                  </div>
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
              Create School
            </button>
          </div>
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
import ImageUpload from "@/Layout/Components/ImageUpload";

export default {
  props: {
    my_modal: Object,
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    ImageUpload,
  },
  data() {
    return {
      loading: false,
      form_visibity: true,
      school_type: {},
      school_adm_cat: {},
      form: {
        definedQuota: {},
      },
      lgaOrigin: {},
      lgaLoading: {},
      lgas: {},
      errorMsg: {},
      school_defined_class_quota: {},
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
    closeMe() {
      this.my_modal.hide("create-school");
    },
    getSchoolType() {
      axios
        .get(this.route("core.structure.school.type"))
        .then((res) => {
          this.school_type = res.data.data;
        })
        .catch((err) => {});
    },
    createSchool() {
      this.loading = true;
      axios
        .post(this.route("core.structure.school.create"), this.form)
        .then((res) => {
          if (res.data.status) {
            toastr.success("School Created Successfully");
            this.closeMe();
            this.$emit("school-created");
          }
        })
        .catch((err) => {
          this.errorMsg = err.response.data.errors;
          this.$swal("Error", err.response.data.message, "error");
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
      axios
        .get(this.route("core.structure.school.get_school_admission_category"))
        .then((res) => {
          this.school_adm_cat = res.data.data;
        })
        .catch((err) => {});
    },
    getDataImg(data) {
      this.form.school_owner_image = data;
    },
    getDataImg2(data) {
      this.form.school_head_image = data;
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
          console.log(res.data, 999);
          this.school_defined_class_quota = res.data;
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
    this.getSchoolType();
    this.fetchMoestLgas();
    this.getSchoolAdmissionCategory();
  },
};
</script>

<style>
</style>
