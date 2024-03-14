<template>
  <div class="main-card card">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <div v-if="teachqualifications == null || teachqualifications.profile_complete == 'false'">
      <!-- <form
        @submit.prevent="updateData"
        enctype="multipart/form-data"
        v-if="
          teachqualifications == null ||
          teachqualifications.profile_complete == 'false'
        "
      >
        <div class="card-header">
          <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
            <badge type="button" class="badge badge-pills badge-alternate px-4">
              <i class="pe-7s-check mr-2"></i> {{ form.userid }}
            </badge>
          </div>
        </div>
        <div class="card-body shadow-none">
          <div class="row">
            <div class="col-md-12">
              <div class="row">
                <div class="col-md-4">
                  <div class="alert alert-danger">
                    Image must not be more than 1 Mb
                  </div>
                  <ImageUpload
                    :prev_img="form.image"
                    @imgData="getDataImg($event)"
                    class="mb-0"
                  />
                  <small
                    class=""
                    style="display: block; color: red"
                    role="alert"
                    v-if="errorMessage.image"
                  >
                    Passport is required</small
                  >
                </div>
                <div class="col-md-8">
                  <div class="row">
                    <div class="col-md-6 mt-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Surname</span>
                        </div>
                        <input
                          type="text"
                          class="form-control"
                          v-model="form.lname"
                          required
                          disabled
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
                          v-model="form.fname"
                          required
                          disabled
                        />
                      </div>
                    </div>
                    <div class="col-md-6 mt-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Middle Name</span>
                        </div>
                        <input
                          type="text"
                          class="form-control"
                          v-model="form.mname"
                          required
                          disabled
                        />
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
                          v-model="form.email"
                          required
                        />
                      </div>
                    </div>
                    <div class="col-md-6 mt-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text"
                            >Years of Expericence</span
                          >
                        </div>
                        <input
                          type="number"
                          class="form-control"
                          v-model="form.years_of_experience"
                          required
                        />
                      </div>
                    </div>
                    <div class="col-md-6 mt-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Date of birth</span>
                        </div>
                        <input
                          type="date"
                          class="form-control"
                          v-model="form.dob"
                          required
                        />
                      </div>
                    </div>
                    <div class="col-md-6 mt-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Sex</span>
                        </div>
                        <select
                          name=""
                          class="form-control custom-select"
                          v-model="form.sex"
                          required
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
                          <span class="input-group-text">Religion</span>
                        </div>
                        <select
                          name=""
                          class="form-control custom-select"
                          v-model="form.religion"
                          required
                        >
                          <option value="">--Select Religion--</option>
                          <option value="Christianity">Christianity</option>
                          <option value="Islam">Islam</option>
                          <option value="Traditional">Traditional</option>
                          <option value="others">Others</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6 mt-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">State of Origin</span>
                        </div>
                        <select
                          name=""
                          class="form-control custom-select"
                          v-model="filters.state_id"
                          @change="fetch_state_lga(filters.state_id)"
                        >
                          <option value="">--Select state--</option>
                          <option
                            v-for="(state, i) in allStates"
                            :key="i"
                            :value="state.id"
                          >
                            {{ state.stname }}
                          </option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6 mt-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">LGA of Origin</span>
                        </div>
                        <select
                          name=""
                          class="form-control custom-select"
                          v-model="form.lga_id"
                          required
                        >
                          <option value="">--Select lga--</option>
                          <option
                            v-for="(lga, i) in state_lgas"
                            :key="i"
                            :value="lga.id"
                          >
                            {{ lga.lganame }}
                          </option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6 mt-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Phone</span>
                        </div>
                        <input
                          type="text"
                          class="form-control"
                          v-model="form.phone"
                          required
                        />
                      </div>
                    </div>
                    <div class="col-md-6 mt-3">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Address</span>
                        </div>
                        <textarea
                          rows="3"
                          class="form-control"
                          v-model="form.address"
                          required
                        ></textarea>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="card mx-3 my-3">
              <div class="card-header">
                Educational Qualification
                <div
                  class="btn-actions-pane-right text-capitalize actions-icon-btn d-flex px-2"
                >
                  <div class="mt-2">
                    <button
                      type="button"
                      class="btn btn-sm btn-alternate btn-block"
                      @click="$bvModal.show('add-qualification')"
                    >
                      <span>Add Qualification</span>
                    </button>
                  </div>
                </div>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-12">
                    <table
                      class="table table-boredered table-hover"
                      v-if="qualifications.length > 0"
                    >
                      <thead>
                        <th>S/N</th>
                        <th>School Name</th>
                        <th>From Year</th>
                        <th>To Year</th>
                        <th>Educational Level</th>
                        <th>School Type</th>
                        <th>Qualification</th>
                        <th>Grade</th>
                        <th>Specialization</th>
                        <th>Action</th>
                      </thead>
                      <tbody>
                        <tr v-for="(q, i) in qualifications" :key="i">
                          <td>{{ i + 1 }}</td>
                          <td>{{ q.school_name }}</td>
                          <td>{{ new Date(q.from_year).toUTCString() }}</td>
                          <td>{{ new Date(q.to_year).toUTCString() }}</td>
                          <td>{{ q.education_level }}</td>
                          <td>{{ q.sch_type }}</td>
                          <td>{{ q.qualification }}</td>
                          <td>{{ q.grade }}</td>
                          <td>{{ q.specialization }}</td>
                          <td>
                            <div
                              class="btn-actions-pane-right text-capitalize actions-icon-btn"
                            >
                              <b-dropdown
                                toggle-class="btn-icon btn-icon-only"
                                variant="link"
                                right
                              >
                                <span slot="button-content">
                                  <font-awesome-icon icon="th" />
                                </span>
                                <div>
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="
                                      $bvModal.show('edit-qualification');
                                      current = q;
                                    "
                                  >
                                    <i
                                      class="pe-7s-note icon-gradient bg-grow-early mr-2"
                                    ></i>
                                    <span>Edit Info</span>
                                  </button>
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="
                                      current = q;
                                      deleteQualification(q.id);
                                    "
                                  >
                                    <i
                                      class="pe-7s-note icon-gradient bg-grow-early mr-2"
                                    ></i>
                                    <span>Delete Qualification</span>
                                  </button>
                                </div>
                              </b-dropdown>
                            </div>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                    <div class="alert alert-info text-center" v-else>
                      <h3>No record found</h3>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="card mx-3 my-3">
              <div class="card-header">Ogun Teach Qualification</div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6 mt-3">
                    <div class="input-group">
                      <div class="input-group-append">
                        <div class="input-group-text">Category Choice</div>
                      </div>
                      <select
                        name=""
                        v-model="form.category_choice"
                        @change="getAllSubjects()"
                        class="form-control custom-select"
                      >
                        <option value="">--select category--</option>
                        <option value="SUBEB">SUBEB</option>
                        <option value="TESCOM">TESCOM</option>
                        <option value="TECHNICAL">TECHNICAL</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6 mt-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">LGA of Posting</span>
                      </div>
                      <select
                        name=""
                        class="form-control custom-select"
                        v-model="form.post_lga_id"
                        required
                      >
                        <option value="">--Select Lga--</option>
                        <option v-for="(lga, i) in lgas" :key="i" :value="lga.id">
                          {{ lga.lganame }}
                        </option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6 mt-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text"
                          >Subject of Interest(Major)</span
                        >
                      </div>
                      <select
                        name=""
                        class="form-control custom-select"
                        v-model="form.major_subject_id"
                        required
                      >
                        <option value="">--Select Subject--</option>
                        <option
                          v-for="(sub, i) in subjects"
                          :key="i"
                          :value="sub.id"
                        >
                          {{ sub.subject_name }}
                        </option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6 mt-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text"
                          >Subject of Interest(Minor)</span
                        >
                      </div>
                      <select
                        name=""
                        class="form-control custom-select"
                        v-model="form.minor_subject_id"
                        required
                      >
                        <option value="">--Select Subject--</option>
                        <option
                          v-for="(sub, i) in subjects"
                          :key="i"
                          :value="sub.id"
                        >
                          {{ sub.subject_name }}
                        </option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
  
        <div class="card-footer">
          <div class="float-right ml-auto">
            <button
              type="button"
              class="mr-2 btn btn-link btn-sm"
              @click="closeMe"
            >
              Cancel
            </button>
            <button type="submit" class="btn btn-primary btn-sm">
              Submit Form
            </button>
          </div>
        </div>
        <b-modal
          size="md"
          id="add-qualification"
          title="Add Your Qualification"
          hide-footer
        >
          <Qualification @fetch="getQualifications()" :my_modal="$bvModal" />
        </b-modal>
        <b-modal size="md" id="edit-qualification" title="Edit Data" hide-footer>
          <Edit
            @fetch="getQualifications()"
            :current="current"
            :my_modal="$bvModal"
          />
        </b-modal>
      </form> -->
      <div class="alert alert-info text-center">
        <h4>Application Closed!!!</h4>
      </div>
    </div>
    <div class="card-body" v-else>
      <div class="row text-center mb-4 mt-4 mb-2">
        <div class="col-md-3"></div>
        <div class="col-md-6">
          <img
            :src="'./images/checkmark.png'"
            style="width: 70px; border-radius: 10%"
            class="mb-2"
          />
          <h4>SUBMISSION NOTIFICATION.</h4>
          <h5 class="py-3">
            Your application has been submitted successfully. Please check back
            later for updates.
          </h5>
          <div class="mt-3">
            <button class="btn btn-primary mr-3" @click="redirect()" type="button">
              Print Form
            </button>
			<inertia-link href="/ogun_teach/centre" class="btn btn-alternate" @click="redirect1()" type="button">
              Screening Test Centres
            </inertia-link>
          </div>
        </div>
        <div class="col-md-3"></div>
      </div>
    </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import Qualification from "../../ogunTeach/Qualifications.vue";
import Edit from "../../ogunTeach/Edit.vue";
import ImageUpload from "@/Layout/Components/ImageUpload";
import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faCalendarAlt,
  faAngleDown,
  faStar,
  faAngleUp,
  faTh,
  faBusinessTime,
  faArrowLeft,
  faArrowRight,
  faCog,
  faDotCircle,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faAngleDown,
  faCalendarAlt,
  faStar,
  faAngleUp,
  faTh,
  faBusinessTime,
  faCog,
  faArrowLeft,
  faArrowRight,
  faDotCircle
);

export default {
  components: {
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    ImageUpload,
    Qualification,
    Edit,
  },
  props: ["my_modal", "details"],
  data() {
    return {
      loading: false,
      form: this.$page.props.auth.user,
      schoolcode: "",
      user: { state_of_origin: "" },
      states: [],
      data: {},
      sessionActive: {},
      getLgaLoading: false,
      lgas: [],
      classes: [],
      originalData: {
        userRecords: { class_programme_id: "", class_name: "" },
        relatedClassess: [],
      },
      errorMessage: {},
      state_lgas: {},
      classes: {},
      p_state_lgas: {},
      allStates: {},
      filters: {
        state_id: "",
      },
      qualifications: [],
      current: {},
      state_lgas: {},
      lgas: {},
      subjects: {},
      teachqualifications: {},
    };
  },

  methods: {
    uploadFile(e) {
      const file = e.target.files[0];
      this.url = URL.createObjectURL(file);
      let reader = new FileReader();
      reader.onloadend = (e) => {
        let photo = e.target;
        this.form.file = photo.result;
        console.log(this.form.file);
      };
      reader.readAsDataURL(file);
    },
    closeMe() {
      this.$bvModal.hide("edit-data-update");
    },
    getDataImg(data) {
      this.form.image = data;
    },
    updateRecord() {
      const selectedClass = this.classes.find(
        (c) => c.class_programme_id === this.form.class_programme_id
      );

      if (selectedClass) {
        this.form.class_name = selectedClass.name;
      } else {
        this.form.class_name = "";
      }
    },
    updateData() {
      this.loading = true;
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
          axios
            .post(this.route("ogun_teach.update_data"), this.form)
            .then((res) => {
              toastr.success("Action successful");
              this.closeMe();
            })
            .catch((err) => {
              this.$swal("Error", err.response.data.message, "error");
            })
            .finally(() => {
              this.getTeachQualification();
              this.$emit("fetch");
              this.closeMe();
              this.loading = false;
            });
        } else {
          this.loading = false;
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    deleteQualification(id) {
      this.loading = true;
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
          axios
            .post(
              this.route("ogun_teach.delete-qualification", {
                id: id,
              })
            )
            .then((res) => {
              toastr.success(res.data.message);
              this.getQualifications();
            })
            .catch((err) => {
              toastr.error(err.response.data.message);
              this.getQualifications();
            })
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.loading = false;
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    getQualifications() {
      this.loading = true;
      axios
        .get(this.route("ogun_teach.get-qualification"))
        .then((res) => {
          this.qualifications = res.data.qualifications;
        })
        .catch((err) => {
          toastr.error("Unable to fetch states, try again later");
        })
        .finally(() => (this.loading = false));
    },
    getTeachQualification() {
      this.loading = true;
      axios
        .get(this.route("ogun_teach.get-teach-qualification"))
        .then((res) => {
          this.teachqualifications = res.data.teach_qualifications;
          if (this.teachqualifications != null) {
            this.filters.state_id = this.$page.props.auth.user.lga.state.id;
            this.fetch_state_lga();
            this.form.years_of_experience =
              this.teachqualifications.years_of_experience;
            this.form.category_choice =
              this.teachqualifications.category_choice;
            this.getAllSubjects();
            this.form.post_lga_id = this.teachqualifications.lga_id;
            this.form.major_subject_id =
              this.teachqualifications.major_subject_id;
            this.form.minor_subject_id =
              this.teachqualifications.minor_subject_id;
          }
        })
        .catch((err) => {
          console.log(err);
          // toastr.error("AN Error Occured");
        })
        .finally(() => (this.loading = false));
    },
    getAllStates() {
      this.loading = true;
      axios
        .get(this.route("api.states"))
        .then((res) => {
          this.allStates = res.data;
        })
        .catch((err) => {
          toastr.error("Unable to fetch states, try again later");
        })
        .finally(() => (this.loading = false));
    },
    getAllSubjects() {
      this.loading = true;
      axios
        .post(this.route("ogun_teach.fetch"), {
          division: this.form.category_choice,
        })
        .then((res) => {
          this.subjects = res.data.subjects;
        })
        .catch((err) => {
          toastr.error("Unable to fetch states, try again later");
        })
        .finally(() => (this.loading = false));
    },
    fetch_state_lga() {
      this.lgaLoading = true;
      axios
        .get(this.route("api.lgas", { id: this.filters.state_id }))
        .then((res) => {
          this.state_lgas = res.data;
        })
        .catch((err) => {
          toastr.error("Unable to fetch lga, try again later");
        })
        .finally(() => (this.lgaLoading = false));
    },
    fetch_states_lga() {
      this.lgaLoading = true;
      axios
        .get(this.route("api.lgas", { id: this.filters.parent_state_id }))
        .then((res) => {
          this.p_state_lgas = res.data;
        })
        .catch((err) => {
          toastr.error("Unable to fetch lga, try again later");
        })
        .finally(() => (this.lgaLoading = false));
    },
    getLgas() {
      axios
        .get("/api/moest/lgas")
        .then((res) => {
          this.lgas = res.data;
        })
        .catch((err) => {})
        .finally(() => {});
    },
    CompleteProfile() {
      this.loading = true;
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
          axios
            .post(this.route("ogun_teach.complete_profile"))
            .then((res) => {
              toastr.success("Action successful");
              this.closeMe();
            })
            .catch((err) => {
              this.$swal(
                "Error",
                "Something went wrong, please try again later ",
                "error"
              );
            })
            .finally(() => {
              // location.reload();
              this.getTeachQualification();
              this.closeMe();
              this.loading = false;
            });
        } else {
          this.loading = false;
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    redirect() {
      this.$inertia.visit("/ogun_teach/printform", {
        method: "get",
        replace: false,
        preserveState: false,
        preserveScroll: false,
        only: [],
      });
    },
  },

  mounted() {
    this.getAllStates();
    this.getLgas();
    this.getQualifications();
    this.getTeachQualification();
    // this.getAllSubjects()
    // this.fetch_states_lga2()
  },
};
</script>

<style></style>
