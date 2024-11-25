<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>

    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <div class="alert alert-danger">
            There are JSS3 students with incomplete record in your school.<br />
            kindly update each of the student record and click the "Update"
            button
          </div>
        </div>
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
                Incomplete JSS3 Student Record Manager
              </div>
            </div>
            <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-4 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Filter by Name</span>
                    </div>
                    <input
                      type="text"
                      name=""
                      id=""
                      class="form-control"
                      v-model="filters.search"
                      @input="getPaginatedStudents(filters)"
                    />
                  </div>
                </div>

                <!-- <div class="col-md-4 mb-2" v-if="$page.props.auth.user.user_type_id != 1">
                  <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Programme</span>
                    </div>
                    <select class="form-control custom-select" v-model="filters.programme_id" @change="getClasses(filters.programme_id); getPaginatedStudents(filters)">
                        <option value="">--Select Programme--</option>
                        <option v-for="program in school_programmes" :key="program.id" :value="program.id">
                         {{program.name}}
                        </option>
                    </select>
                  </div>
                </div> -->

                <!-- <div class="col-md-4 mb-2" v-if="$page.props.auth.user.user_type_id != 1">
                  <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text" v-if="getClassesLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                        <span class="input-group-text" v-else>Class</span>
                    </div>
                    <select class="form-control custom-select" v-model="filters.class_school_id" @change="getPaginatedStudents(filters)">
                        <option value="">--Select Class--</option>
                        <option v-for="cl_sch in class_school" :key="cl_sch.id" :value="cl_sch.id">{{cl_sch.name}}{{cl_sch.armname}}</option>
                    </select>
                  </div>
                </div> -->

                <div
                  class="col-md-4 mb-2"
                  v-if="$page.props.auth.user.user_type_id == 1"
                >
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

                <div
                  class="col-md-4 mb-2"
                  v-if="$page.props.auth.user.user_type_id == 1"
                >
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

                <div
                  class="col-md-4 mb-2"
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
              </div>

              <div class="">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div class="table-responsive" v-if="students.data.length">
                  <table
                    class="table table-sm table-striped table-bordered table-hover"
                    style="width: 1200px"
                  >
                    <thead>
                      <tr>
                        <th width="3%">#</th>
                        <th width="25%">Student Info</th>
                        <th width="9%">Sex</th>
                        <th width="10%">DoB</th>
                        <th width="15%">Birth Cert. No</th>
                        <th width="20%" class="text-center">LGA of Origin</th>
                        <th width="20%" class="text-center">LGA of Birth</th>
                        <th width="30%">Physical Challenge</th>
                        <th width="5%">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(stu, index) in students.data" :key="index">
                        <td>{{ index + 1 }}</td>
                        <td>
                          <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                              <div class="widget-content-left mr-3">
                                <img
                                  width="42"
                                  height="50"
                                  :src="stu.image"
                                  alt=""
                                  class="rounded"
                                />
                              </div>
                              <div class="widget-content-left">
                                <div class="widget-heading">
                                  {{
                                    stu.lname +
                                    " " +
                                    stu.fname +
                                    " " +
                                    stu.mname
                                  }}
                                </div>
                                <div
                                  v-if="stu.userid"
                                  class="badge badge-danger"
                                >
                                  {{ stu.userid }}
                                </div>
                              </div>
                              <button class="btn btn-outline-alternate ml-auto">
                                <span
                                  class="fa fa-camera"
                                  @click="
                                    getCurrent(stu);
                                    $bvModal.show('change-pic');
                                  "
                                ></span>
                              </button>
                            </div>
                          </div>
                        </td>
                        <td>
                          <div class="input-group">
                            <select
                              class="form-control custom-select"
                              v-model="stu.sex"
                            >
                              <option value="">--Choose Sex--</option>
                              <option value="male">Male</option>
                              <option value="female">Female</option>
                            </select>
                          </div>
                        </td>
                        <td>
                          <div class="input-group">
                            <input
                              type="date"
                              min="01-01-2005"
                              name=""
                              id=""
                              class="form-control"
                              v-model="stu.dob"
                            />
                          </div>
                          <div v-if="dobError == true" class="text-danger">
                            Please enter the student's correct dob!!!
                          </div>
                        </td>
                        <td>
                          <div class="input-group">
                            <input
                              type="text"
                              name=""
                              id=""
                              class="form-control"
                              v-model="stu.birth_cert_no"
                            />
                          </div>
                        </td>
                        <td>
                          <div class="row">
                            <div class="col-md-12 mb-3">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text">State</span>
                                </div>
                                <select
                                  name=""
                                  class="form-control custom-select"
                                  :id="'or_st_' + stu.id"
                                  v-model="stu.state_id"
                                  @change="fetch_state_lga(stu.state_id)"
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
                            <div class="col-md-12">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <!-- <span class="input-group-text" v-if="lgaLoading"><i class="fa fa-1x fa-spinner fa-spin"></i></span> -->
                                  <span class="input-group-text">LGA</span>
                                </div>
                                <select
                                  name=""
                                  class="form-control custom-select"
                                  :id="'or_lg_' + stu.id"
                                  v-model="stu.lga_id"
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
                          </div>
                        </td>
                        <td>
                          <div class="row">
                            <div class="col-md-12 mb-3">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text">State</span>
                                </div>
                                <select
                                  name=""
                                  class="form-control custom-select"
                                  :id="'br_st_' + stu.id"
                                  v-model="stu.birth_state_id"
                                  @change="
                                    fetch_birth_state_lga(stu.birth_state_id)
                                  "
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
                            <div class="col-md-12">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <!-- <span class="input-group-text" v-if="lgaLoading"><i class="fa fa-1x fa-spinner fa-spin"></i></span> -->
                                  <span class="input-group-text">LGA</span>
                                </div>
                                <select
                                  name=""
                                  class="form-control custom-select"
                                  :id="'br_lg_' + stu.id"
                                  v-model="stu.lga_of_birth_id"
                                >
                                  <option value="">--Select lga--</option>
                                  <option
                                    v-for="(lga, i) in birth_state_lgas"
                                    :key="i"
                                    :value="lga.id"
                                  >
                                    {{ lga.lganame }}
                                  </option>
                                </select>
                              </div>
                            </div>
                          </div>
                        </td>
                        <td>
                          <form>
                            <div
                              class="custom-control custom-radio custom-control-inline"
                            >
                              <input
                                v-model="stu.physically_challenged"
                                type="radio"
                                class="custom-control-input"
                                :id="`customRadio${index}`"
                                name="example"
                                value="yes"
                              />
                              <label
                                class="custom-control-label"
                                :for="`customRadio${index}`"
                                >Yes</label
                              >
                            </div>
                            <div
                              class="custom-control custom-radio custom-control-inline"
                            >
                              <input
                                v-model="stu.physically_challenged"
                                type="radio"
                                class="custom-control-input"
                                :id="`customRadios${index}`"
                                name="example"
                                value="no"
                              />
                              <label
                                class="custom-control-label"
                                :for="`customRadios${index}`"
                                >No</label
                              >
                            </div>
                          </form>
                          <div
                            v-if="stu.physically_challenged == 'yes'"
                            class="mt-3"
                          >
                            <!-- <div class="col-md-6 col-6 mb-2" > -->
                            <b-form-group v-slot="{ ariaDescribedby }">
                              <b-form-checkbox-group
                                id="checkbox-group-2"
                                v-model="stu.challenge_values"
                                :aria-describedby="ariaDescribedby"
                                name="flavour-2"
                              >
                                <b-form-checkbox
                                  v-for="chlng in allChallenges"
                                  :key="chlng.name"
                                  :value="chlng.id"
                                >
                                  {{ chlng.name }}
                                </b-form-checkbox>
                              </b-form-checkbox-group>
                            </b-form-group>
                            <!-- <div class="form-check-inline">
                                        <label class="form-check-label text-capitalize">
                                            <input type="checkbox" class="form-check-input">
                                                {{chlng.name}}
                                        </label>
                                    </div> -->
                            <!-- </div> -->
                          </div>
                        </td>
                        <td>
                          <span
                            class="input-group-text"
                            v-if="post_loading == stu.user_id"
                            ><i class="fa fa-spinner fa-pulse fa-1x"></i
                          ></span>
                          <button
                            type="button"
                            v-else
                            @click="updateStudent(stu)"
                            class="btn btn-sm btn-alternate"
                          >
                            Update
                          </button>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div class="alert alert-info shadow-sm" v-else>
                  <h4>No records found</h4>
                </div>
              </div>
            </div>
            <div class="card-footer">
              <pagination
                :links="students.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <!-- create Application modal -->
    <b-modal id="create-student" size="lg" hide-footer title="Create Student">
      <CreateStudent
        :my_modal="this.$bvModal"
        :lgas="lgas"
        :school_type="school_type"
        @student_created="
          getPaginatedStudents(this.filters);
          getAnalytics(this.filters);
        "
      />
    </b-modal>
    <!-- END create Application modal -->
    <!-- create Application modal -->
    <b-modal id="edit-student" size="lg" hide-footer title="Edit Student">
      <EditStudent
        :my_modal="this.$bvModal"
        :data="edit_student"
        @updated="
          getPaginatedStudents(this.filters);
          getAnalytics(this.filters);
        "
      />
    </b-modal>
    <!-- END create Application modal -->
    <b-modal
      id="upload-student"
      size="lg"
      hide-footer
      title="Add Multiple Students"
    >
      <UploadStudent
        :my_modal="this.$bvModal"
        :lgas="lgas"
        :school_type="school_type"
        @student-uploaded="
          getPaginatedStudents(filters);
          getAnalytics(filters);
        "
      />
    </b-modal>

    <!-- Edit Profile  picture modal  -->
    <b-modal
      id="change-pic"
      size="md"
      hide-footer
      title="Change profile picture"
    >
      <ChangeImage
        :my_modal="this.$bvModal"
        :user="{
          id: edit_student.user_id,
          img: edit_student.image,
          type: 'Student',
        }"
        @update-image="getPaginatedStudents()"
      />
    </b-modal>

    <!-- <b-modal
        id="upload-image"
        size="lg"
        hide-footer
        title="Upload Application BECE Passport."
      >
        <uploadPassport :my_modal="this.$bvModal" :user="{id:current.id,img: current.img}" @update-image="fetchParentApplicants(admissions.id)" />
      </b-modal> -->
    <!-- End Profile picture modal -->
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";
import CreateStudent from "./Partials/CreateStudent";
import EditStudent from "./Partials/EditStudent";
import UploadStudent from "./Partials/UploadMultiple";
import VueElementLoading from "vue-element-loading";
import ChangeImage from "../../../Auth/Profile/ChangeImage.vue";
import toastr from "toastr";
import vSelect from "vue-select";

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
  components: {
    PageTitle,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    CreateStudent,
    EditStudent,
    VueElementLoading,
    UploadStudent,
    "v-select": vSelect,
    ChangeImage,
  },
  data() {
    return {
      heading: "Students (Uncompleted Student Data)",
      subheading:
        "The records listed here are students with incomplete data. Fill in the missing data and click the save icon button",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      current_users: null,
      students: { data: [] },
      school_id: this.$page.props.auth.school.id,
      school_programmes: {},
      getClassesLoading: false,
      class_school: {},
      user_types: {},
      current: {},
      filters: {},
      edit_student: {},
      loading: false,
      sts: false,
      sch_n: "",
      lgas: "",
      counts: {},
      school_type: [],
      schools: [],
      student_analytics: [],
      post_loading: false,
      state_id: "",
      allStates: [],
      state_lgas: [],
      birth_state_lgas: [],
      lgaLoading: false,
      allChallenges: {},
      studentChallenge: [],
      currentPg: false,
      dobCorrect: false,
      dobError: false,
    };
  },
  methods: {
    // method to get all teachers
    getPaginatedStudents(fil = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : this.route("core.users.students.uncompleted.jss3_data");
      axios
        .post(uri, { filters: fil })
        .then((res) => {
          this.students = res.data.data;
          this.counts.total = res.data.total;
          this.counts.female_count = res.data.female_count;
          this.counts.male_count = res.data.male_count;

          this.students.data.forEach((stu) => {
            if (stu.challenges_value) {
              stu.challenge_values = JSON.parse(stu.challenges_value);
            }
          });
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getNextPage(k) {
      this.getPaginatedStudents(this.filters, k);
      this.currentPg = k;
    },
    getCurrent(data) {
      this.edit_student = data;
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
    fetch_state_lga(id) {
      this.lgaLoading = true;
      axios
        .get(this.route("api.lgas", { id: id }))
        .then((res) => {
          this.state_lgas = res.data;
        })
        .catch((err) => {
          toastr.error("Unable to fetch lga, try again later");
        })
        .finally(() => (this.lgaLoading = false));
    },
    fetch_birth_state_lga(id) {
      this.lgaLoading = true;
      axios
        .get(this.route("api.lgas", { id: id }))
        .then((res) => {
          this.birth_state_lgas = res.data;
        })
        .catch((err) => {
          toastr.error("Unable to fetch lga, try again later");
        })
        .finally(() => (this.lgaLoading = false));
    },
    getAllPhysicalChallenges() {
      this.loading = true;
      axios
        .get(this.route("core.users.students.uncompleted.physical_challenges"))
        .then((res) => {
          this.allChallenges = res.data;
        })
        .catch((err) => {
          // toastr.error("Unable to fetch states, try again later");
        })
        .finally(() => (this.loading = false));
    },
    purgeStudent(user_id) {
      this.$swal({
        icon: "warning",
        title: "Remove Student Record",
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
          axios({
            method: "post",
            url: this.route("core.users.students.purge"),
            data: { user_id: user_id },
          })
            .then((res) => {
              toastr.success("Operation Successful", "success");
              this.loading = false;
              //  this.getPaginatedStudents(this.filters);
            })
            .catch((err) => {
              this.loading = false;
              toastr.error("Error Removing Students Record", "error");
            })
            .finally(() => {
              this.loading = false;
              this.getPaginatedStudents(this.filters);
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    getUserType() {
      this.loading = true;
      axios
        .get(route("core.users.get_user_type"))
        .then((res) => {
          this.user_types = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getCurrentData(data) {
      this.current = data;
    },

    doLoginAs(id, name) {
      this.$swal({
        icon: "info",
        title: "Login As " + name,
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          // this.$swal("Info", "Cannot delete question.", "info");
          this.$inertia.visit(route("dologin"), {
            method: "post",
            data: { id: id },
            onFinish: (page) => {
              location.reload();
            },
          });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    fetchMoestLgas() {
      axios.get(this.route("api.get_moest_lga")).then((res) => {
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
    getSchool(filters = null) {
      this.loading = true;
      let uri = this.route("core.structure.school.get");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.schools = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getAnalytics(filt = null) {
      axios
        .post(this.route("core.users.students.analytics"), { filters: filt })
        .then((res) => {
          this.student_analytics = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.analytics_loading = false;
        });
    },
    profileLink(id) {
      let profile_link = this.route("profile", { user_id: id });
      return profile_link;
    },
    subtractYears(dob, numOfYears, date = new Date()) {
      var maxDate = new Date(date.getTime());
      maxDate.setFullYear(maxDate.getFullYear() - numOfYears);

      dob.setFullYear(dob.getFullYear());

      var dobyear = dob.toLocaleString("default", { year: "numeric" });
      var maxyear = maxDate.toLocaleString("default", { year: "numeric" });

      if (maxyear < dobyear || dobyear < 2000) {
        this.dobError = true;
        this.dobCorrect = false;
      } else {
        this.dobCorrect = true;
      }
    },
    updateStudent(post_data) {
      this.subtractYears(new Date(post_data.dob), 2);
      if (this.dobCorrect == true) {
        if (
          post_data.sex == null ||
          post_data.dob == "0000-00-00" ||
          /* post_data.birth_cert_no == null || */ post_data.lga_id == null ||
          post_data.lga_of_birth_id == null
        ) {
          this.$swal({
            icon: "warning",
            title: "Missing Student required data",
            text: "The form is still missing some required data",
            type: "warning",
          });
          return false;
        }

        this.post_loading = post_data.user_id;

        axios
          .post(this.route("core.users.students.update_student"), post_data)
          .then((res) => {
            toastr.success("Student updated Successfully");
            this.getPaginatedStudents(this.filters, this.currentPg);
          })
          .catch((err) => {
            toastr.error("Unable to update student");
          })
          .finally(() => {
            this.post_loading = false;
          });
      }
    },

    getSchoolProgrammes() {
      let url = this.route("api.school_programme", {
        school_id: this.school_id,
      });
      axios.get(url).then((res) => {
        this.school_programmes = res.data.data;
      });
    },
    getClasses(id) {
      this.getClassesLoading = true;
      let url = this.route("api.get_school_classes", { programme_id: id });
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

    uploadImage(user_id) {},
  },
  computed: {},
  mounted() {
    this.getSchoolProgrammes();
    this.getPaginatedStudents();
    this.fetchMoestLgas();
    this.getSchoolType();
    this.getAllStates();
    this.getAllPhysicalChallenges();
    this.fetch_state_lga(0);
    this.fetch_birth_state_lga(0);
  },
  layout: (h, page) => h(Main, [page]),
};
</script>

<style></style>
