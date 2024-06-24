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
                  :src="form.user_image"
                    alt="individual image"
                    style="width: 50px; height: 50px; border-radius: 100%"
                  />
                </div>
                <div style="line-height: 1.6">
                  <p class="card-title text-center mb-0">
                    <b>
                      {{ form.lname + " " + form.fname + " " + form.mname }}</b
                    >
                    <span class="light-text">{{ form.userid }}</span>
                  </p>
                  <p class="text-center mb-0" style="word-spacing: 5px">
                    {{ form.user_dob == null ? "Nill" : form.user_dob }} {{ form.sex }}
                  </p>
                </div>
                <hr />
                <div class="py-1">
                  <div class="" style="font-size: 10px; font-weight: bolder">
                    Current School:
                    <span class="" style="font-size: 10px; font-weight: bolder">
                      {{ form.prev_sch_name }}
                    </span>
                  </div>
                </div>

                <div class="py-1">
                  <div class="" style="font-size: 10px; font-weight: bolder">
                    Current School Code:
                    <span
                      class=""
                      style="font-size: 10px; font-weight: bolder"
                      >{{ "(" + form.prev_sch_code + ")" }}</span
                    >
                  </div>
                </div>
                <div class="py-1">
                  <div class="" style="font-size: 10px; font-weight: bolder">
                    Current School LGA:
                    <span
                      class=""
                      style="font-size: 10px; font-weight: bolder"
                      >{{ form.prev_sch_lga }}</span
                    >
                  </div>
                </div>
                <!-- <div class="py-1">
                  <div class="" style="font-size: 10px; font-weight: bolder">
                    Current School Type:
                    <span
                      class=""
                      style="font-size: 10px; font-weight: bolder"
                      >{{ form.prev_sch_code }}</span
                    >
                  </div>
                </div> -->

                <!-- <div class="py-1">
                  <div class="" style="font-size: 10px; font-weight: bolder">
                    Teaching Subject:
                    <span class="" style="font-size: 10px; font-weight: bolder"
                      >Mathematics</span
                    >
                  </div>
                </div> -->

                <!-- <div class="py-1">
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
                      >{{ form.years_of_activity }} Years</span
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
                        {{ form.qualification_name }}
                      </td>
                    </tr>

                    <tr>
                      <td style="font-size: 10px; font-weight: bolder">
                        Institution
                      </td>
                      <td style="font-size: 10px; font-weight: bolder">
                        {{ form.institution_name }}
                      </td>
                    </tr>
                    <tr>
                      <td style="font-size: 10px; font-weight: bolder">
                        Subject Expertise
                      </td>
                      <td style="font-size: 10px; font-weight: bolder">
                        {{ form.subject_expertise }}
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
                <h5 class="card-title">School Transferred</h5>

                <div class="py-3">
                  <div class="" style="font-size: 10px; font-weight: bolder">
                    School:
                    <span class="" style="font-size: 10px; font-weight: bolder">
                      {{ form.new_sch_name }}
                    </span>
                  </div>
                </div>
                <div class="py-3">
                  <div class="" style="font-size: 10px; font-weight: bolder">
                    Code:
                    <span class="" style="font-size: 10px; font-weight: bolder">
                      {{ form.new_sch_code }}
                    </span>
                  </div>
                </div>
                <div class="py-3">
                  <div class="" style="font-size: 10px; font-weight: bolder">
                    LGA:
                    <span
                      class=""
                      style="font-size: 10px; font-weight: bolder"
                      >{{ "(" + form.new_sch_lga + ")" }}</span
                    >
                  </div>
                </div>
                <div class="py-3">
                  <div class="" style="font-size: 10px; font-weight: bolder">
                    Available (Mathematic) teacher:
                    <span class="" style="font-size: 10px; font-weight: bolder"
                      >3</span
                    >
                  </div>
                </div>
              </div>
            </div>

            <div class="d-grid gap-1 d-md-flex justify-content-md-end pt-5">
              <button
                type="button"
                class="btn btn-outline-primary text-danger mr-3"
                @click="declineTransfer(form)"
              >
                Decline
              </button>
              <button
                class="btn btn-primary"
                type="button"
                @click="approveTransfer(form)"
              >
                Approve
              </button>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 text-danger btn btn-link btn-sm">
          Cancel
        </button>
        <!-- <button type="submit" class="btn btn-primary btn-sm">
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
  props: ["my_modal", "data", "staff_no"],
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
      school_select: {
        school_id: {},
      },
      transfer_list: {},
    };
  },

  methods: {
    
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
    approveTransfer(data) {
      this.$swal({
        icon: "warning",
        title: "Approve Transfer",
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
          let url = this.route("staff_transfer.approveTransfer", {
            id: data.userid,
            staff_transfers_id: data.staff_transfers_id,
          });
          axios
            .post(url)
            .then((res) => {
              this.loading = false;
              toastr.success("Transfer Approved Successfully");
          this.$emit("transfer-treated");

              this.closeMe()
            })
            .catch((err) => {
              this.loading = false;
              // toastr.error("Unable approve transfer");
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
    closeMe() {
      this.my_modal.hide("treat-transfer");
    },

    declineTransfer(data) {
      this.$swal({
        icon: "warning",
        title: "Decline Transfer",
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
          let url = this.route("staff_transfer.declineTransfer", {
            id: data.userid,
            staff_transfers_id: data.staff_transfers_id,
          });
          axios
            .post(url)
            .then((res) => {
              this.loading = false;
              toastr.success("Transfer declined Successfully");
          this.$emit("transfer-treated");

              this.closeMe()
              
            })
            .catch((err) => {
              this.loading = false;
              // toastr.error("Unable to decline transfer");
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
    
  },
  mounted() {
    this.form = this.staff_no;
    console.log(this.form, 122333);
    this.getDetails(this.form.userid);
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