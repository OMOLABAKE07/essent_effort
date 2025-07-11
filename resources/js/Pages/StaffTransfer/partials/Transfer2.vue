<template>
  <div class="main-card card">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="createTransfer" enctype="multipart/form-data">
      <div class="card-body">
        <!-- created on jun 20/2024 -->
        <div class="row">
          <div class="col-sm-6 mb-3 mb-sm-0">
            <div class="card">
              <div class="card-body pt-0">
                <div class="text-center">
                  <img
                    :src="form.image"
                    alt="individual image"
                    style="width: 50px; height: 50px; border-radius: 100%"
                  />
                </div>
                <div style="line-height: 1.6">
                  <p class="card-title text-center mb-0">
                    <b>{{
                      details.lname + " " + details.fname + " " + details.mname
                    }}</b>
                    <span class="light-text">{{ details.userid }}</span>
                  </p>
                  <p class="text-center mb-0" style="word-spacing: 5px">
                    {{
                      (details.dob == null ? "Nill" : details.dob) +
                      " " +
                      details.sex
                    }}
                  </p>
                </div>
                <hr />
                <div class="py-1">
                  <div class="" style="font-size: 10px; font-weight: bolder">
                    Current School:
                    <span class="" style="font-size: 10px; font-weight: bolder">
                      {{ staff_detail.school_name }}
                    </span>
                  </div>
                </div>
                <div class="py-1">
                  <div class="" style="font-size: 10px; font-weight: bolder">
                    Current School Code:
                    <span
                      class=""
                      style="font-size: 10px; font-weight: bolder"
                      >{{ "(" + staff_detail.school_code + ")" }}</span
                    >
                  </div>
                </div>
                <div class="py-1">
                  <div class="" style="font-size: 10px; font-weight: bolder">
                    Current School LGA:
                    <span
                      class=""
                      style="font-size: 10px; font-weight: bolder"
                      >{{ staff_detail.lganame }}</span
                    >
                  </div>
                </div>
                <!-- <div class="py-1">
                  <div class="" style="font-size: 10px; font-weight: bolder">
                    Teaching Subject:
                    <span class="" style="font-size: 10px; font-weight: bolder"
                      >Mathematics</span
                    >
                  </div>
                </div>

                <div class="py-1">
                  <div class="" style="font-size: 10px; font-weight: bolder">
                    Class:
                    <span class="" style="font-size: 10px; font-weight: bolder"
                      >JSS 2</span
                    >
                  </div>
                </div> -->

                <div class="py-2">
                  <div class="" style="font-size: 10px; font-weight: bolder">
                    Active years:
                    <span class="" style="font-size: 10px; font-weight: bolder"
                      >{{
                        transfer_list &&
                        transfer_list[0] &&
                        transfer_list[0].years_of_activity
                      }}
                      Years</span
                    >
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-sm-6">
            <div class="card round">
              <div class="card-body">
                <h5 class="card-title"><b>Academic Qualification</b></h5>
                <!-- <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                <a href="#" class="btn btn-primary">Go somewhere</a> -->
                <table class="table table-bordered">
                  <tbody>
                    <tr>
                      <td style="font-size: 10px; font-weight: bolder">
                        Qualification
                      </td>
                      <td style="font-size: 10px; font-weight: bolder">
                        {{
                          transfer_list &&
                          transfer_list[0] &&
                          transfer_list[0].qualification_name
                        }}
                      </td>
                    </tr>

                    <tr>
                      <td style="font-size: 10px; font-weight: bolder">
                        Institution
                      </td>
                      <td style="font-size: 10px; font-weight: bolder">
                        {{
                          transfer_list &&
                          transfer_list[0] &&
                          transfer_list[0].institution_name
                        }}
                      </td>
                    </tr>
                    <tr>
                      <td style="font-size: 10px; font-weight: bolder">
                        Subject Expertise
                      </td>
                      <td style="font-size: 10px; font-weight: bolder">
                        {{
                          transfer_list &&
                          transfer_list[0] &&
                          transfer_list[0].subject_expertise
                        }}
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <div class="row mt-3 mb-3">
          <div class="col-sm-6">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Transfer History</h5>
                <div class="row">
                  <div class="col-md-12">
                    <div class="scroll-area-lg" style="overflow-x: scroll">
                      <div class="table-responsive-sm">
                        <table
                          class="table table-sm table-striped table-bordered table-hover"
                        >
                          <thead>
                            <tr>
                              <td width="3%">#</td>
                              <!-- <th width="6%">User ID</th> -->
                              <td width="30%">
                                <small
                                  class="text-sm font-weight-bold"
                                  style="white-space: nowrap"
                                  >Teacher Details</small
                                >
                              </td>
                              <td width="30%">
                                <small
                                  class="text-sm font-weight-bold"
                                  style="white-space: nowrap"
                                  >Transfer from</small
                                >
                              </td>
                              <td width="30%">
                                <small
                                  class="text-sm font-weight-bold"
                                  style="white-space: nowrap"
                                  >Transfer to</small
                                >
                              </td>
                              <td width="2%">
                                <small
                                  class="text-sm font-weight-bold"
                                  style="white-space: nowrap"
                                  >Status</small
                                >
                              </td>
                              <td width="10%">
                                <small
                                  class="text-sm font-weight-bold"
                                  style="white-space: nowrap"
                                  >Session</small
                                >
                              </td>
                              <td width="5%">
                                <small
                                  class="text-sm font-weight-bold"
                                  style="white-space: nowrap"
                                  >Action</small
                                >
                              </td>
                            </tr>
                          </thead>
                          <tbody>
                            <tr
                              v-for="(user, index) in transfer_list"
                              :key="index"
                            >
                              <td>{{ index + 1 }}</td>

                              <td width="30%">
                                <small
                                  class="text-sm text-dark"
                                  style="white-space: nowrap"
                                >
                                  {{
                                    user.lname +
                                    " " +
                                    user.fname +
                                    " " +
                                    user.mname
                                  }}</small
                                >
                              </td>
                              <td>
                                <small
                                  class="text-sm"
                                  style="white-space: nowrap"
                                  >{{
                                    user &&
                                    user.prev_sch_name +
                                      "(" +
                                      user.prev_sch_code +
                                      ")"
                                  }}</small
                                >
                              </td>
                              <td>
                                <small
                                  class="text-sm"
                                  style="white-space: nowrap"
                                  >{{
                                    user &&
                                    user.new_sch_name +
                                      "(" +
                                      user.new_sch_code +
                                      ")"
                                  }}</small
                                >
                              </td>
                              <td>
                                <small
                                  class="mb-2 mr-2 text-sm badge badge-pill badge-success"
                                  style="white-space: nowrap"
                                >
                                  <span
                                    class="badge"
                                    :class="{
                                      'badge-info': user.status == 'pending',
                                      'badge-danger': user.status == 'declined',
                                      'badge-success':
                                        user.status == 'approved',
                                    }"
                                  >
                                    {{ user.status }}
                                  </span></small
                                >
                              </td>
                              <td>
                                <small
                                  class="text-sm"
                                  style="white-space: nowrap"
                                >
                                  {{ user.session_name }}</small
                                >
                              </td>

                              <td>
                                <div
                                  class="btn-actions-pane-right actions-icon-btn"
                                >
                                  <b-dropdown
                                    toggle-class="btn-icon btn-icon-only"
                                    variant="link"
                                    right
                                  >
                                    <span slot="button-content">
                                      <font-awesome-icon icon="th" />
                                    </span>
                                  </b-dropdown>
                                </div>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 mb-3">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title text-center">Transfer Arena</h5>
                <p>
                  <small
                    >Please use the filter below to narrow down to the school
                    you are initiating the transfer to.
                  </small>
                </p>

                <div class="row" v-if="details">
                  <div class="col-md-6">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">School LGA</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="school_select.lga"
                        @change="getSchool(school_select)"
                      >
                        <option value="">--Choose LGA--</option>
                        <option
                          v-for="lga in lgas"
                          :value="lga.id"
                          :key="lga.id"
                        >
                          {{ lga.lganame }}
                        </option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6 mb-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">School Type</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="school_select.school_type"
                        @change="getSchool(school_select)"
                      >
                        <option value="">--Choose --</option>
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
                  <div class="col-md-12 mt-3 mb-2">
                    <v-select
                      class="v-select"
                      label="school_name"
                      v-model="school_select.school_id"
                      :options="schools"
                      :required="true"
                    ></v-select>
                  </div>
                </div>
              </div>
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-end pt-5">
              <button type="submit" class="btn btn-primary btn-sm">
                Initiate Transfer
              </button>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button
          type="button"
          class="mr-2 text-danger btn btn-link btn-sm"
          @click="closeMe"
        >
          Cancel
        </button>
        <!-- <button type="submit" class="btn btn-primary btn-sm" v-if="confirm">
          Initiate Transfer
        </button> -->
      </div>
    </form>
  </div>
</template>
<script>
import VueMask from "v-mask";
import toastr from "toastr";
import ImageUpload from "@/Layout/Components/ImageUpload";
import vSelect from "vue-select";
import VueElementLoading from "vue-element-loading";
import Pagination from "@/Layout/Components/Pagination";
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
    "font-awesome-icon": FontAwesomeIcon,
    VueMask,
    ImageUpload,
    VueElementLoading,
    "v-select": vSelect,
  },
  props: ["my_modal", "data", "staff_no", "staff_detail"],
  data() {
    return {
      form: {},
      selected: {},
      teacher_data: {},
      sch_n: "",
      loading: false,
      details: false,
      confirm: false,
      getClassesLoading: false,
      getLgaLoading: false,
      searchLoading: false,
      filters: {},
      localGovt: {},
      school_adm_cat: {},
      school_type: {},
      schools: [],
      error_mssg: "",
      school_programmes: [],
      warning_show: false,
      lgas: [],
      class_school: [],
      transfer_list: {},
      // staff_detail: {},
      school_select: {
        school_id: {},
      },
    };
  },

  methods: {
    createTransfer() {
      this.loading = true;
      let url = this.route("staff_transfer.createTransfer");
      axios
        .post(url, {
          teacher_data: this.teacher_data,
          school_select: this.school_select,
          fordata: this.form,
        })
        .then((res) => {
          this.loading = false;
          toastr.success("Transfer made Successfully");
          this.$emit("transfer-created");
          this.closeMe();
        })
        .catch((err) => {
          this.loading = false;
          toastr.error("Unable to make transfer");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getSchools(id) {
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
    getDataImg(data) {
      this.form.image = data;
    },
    fetchMoestLgas() {
      let url = this.route("api.get_moest_lga");
      axios.get(url).then((res) => {
        this.localGovt = res.data;
      });
    },
    getSchoolProgrammes(schid) {
      this.getLgaLoading = true;
      let url = this.route("api.school_programme", { school_id: schid });
      axios
        .get(url)
        .then((res) => {
          this.lgas = res.data.data;
          this.getLgaLoading = false;
        })
        .catch((err) => {
          this.getLgaLoading = false;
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
    getSchCategory() {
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
    getPaginatedSchools(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.route("core.structure.school.paginated");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          if (res.data.status) {
            this.schools = res.data.data;
            this.warning_show = true;
          }
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    closeMe() {
      this.my_modal.hide("make-transfer2");
    },
    confirmDetails() {
      this.confirm = true;
    },
    clearDetails() {
      this.details = false;
      this.confirm = false;
      this.closeMe();
    },
    getSchool(filters = null) {
      this.loading = true;
      axios
        .post(this.route("staff_transfer.get"), { filters: filters })
        .then((res) => {
          this.schools = res.data.data;
          this.warning_show = true;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    fetchMoestLgas() {
      axios.get(this.route("api.get_moest_lga")).then((res) => {
        this.lgas = res.data;
      });
    },
    profileLink(id) {
      let profile_link = this.route("profile", { user_id: id });
      return profile_link;
    },
    getDetails(teacher_id) {
      this.searchLoading = true;
      this.tableStatus = false;
      axios
        .get("staff_transfer/searchedTeacher/" + teacher_id)
        .then((res) => {
          this.transfer_list = res.data.tranfer_history;
          this.school_select.lga = this.transfer_list.state_lga_id;

          if (res.data.data) {
            this.details = res.data.data;
            this.teacher_data = res.data.data;
            this.form.userid = teacher_id;
            this.form.user_id = res.data.id;
            this.form.dob = res.data.dob;
            this.form.image = res.data.image;
            this.form.from = res.data.schid;
            this.form.type = "Teacher Transfer";
          } else {
            toastr.error(
              "User with the id " + teacher_id + " does not exist ",
              "Ooops!!!"
            );
          }
          this.tableStatus = true;
          this.searchLoading = false;
        })
        .catch((err) => {
          this.details = false;
          this.tableStatus = false;
          this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.searchLoading = false;
        });
    },
  },
  mounted() {
    this.fetchMoestLgas();
    this.getSchCategory();
    this.getSchoolType();
    this.form.teacher_id = this.staff_no;
    this.getDetails(this.form.teacher_id);
    // this.staff_detail = this.staff_detail;
  },
};
</script>
<style scoped>
.v-select {
  background-color: white !important;
}

tr,
td {
  padding: 19px;
}
</style>