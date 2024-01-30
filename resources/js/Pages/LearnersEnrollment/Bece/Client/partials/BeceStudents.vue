<template>
  <div>
    <div class="main-card card" v-if="form_visibility">
      <!-- <form @submit.prevent="createAccount"  v-if="form_visibity"> -->
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-body">
        <div class="row">
          <div class="col-sm-12">
            <div class="mb-3 card">
              <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
              />
              <div class="card-body">
                <div class="row" v-if="applicants != ''">
                  <VueElementLoading
                    :active="BeceStudentloading"
                    spinner="line-scale"
                    color="var(--primary)"
                  />
                  <div class="col-12">
                    <div class="row">
                      <div class="col-6">
                        <div class="alert alert-danger">
                          You Have some kind of payments you need to make for
                          successfully applying for <strong>BECE</strong>
                          <ul>
                            <li
                              v-for="(
                                payment, i
                              ) in admission.admission_payments"
                              :key="i"
                            >
                              {{
                                payment.payment_schedule.payment_name.name +
                                "/" +
                                payment.payment_schedule.payment_revenue
                                  .revenue_name +
                                "/" +
                                payment.payment_schedule.payment_gateway.name
                              }}
                              <span class="float-right">
                                <strong>{{
                                  payment.payment_schedule.amount
                                }}</strong>
                              </span>
                            </li>
                          </ul>
                        </div>
                      </div>
                      <div class="col-6">
                        <div class="alert alert-info">
                          <div class="row">
                            <div class="col-6">
                              <h2>
                                <strong
                                  >₦{{
                                    (
                                      admission.admission_payments[0]
                                        .payment_schedule.amount *
                                      calculateSelected.length
                                    ).toLocaleString()
                                  }}</strong
                                >
                              </h2>
                            </div>
                            <div class="col-6">
                              <button
                                class="btn btn-primary ml-3"
                                @click="makePayment()"
                              >
                                Make Payment
                              </button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div
                    class="col-12 text-right my-3"
                    v-if="$page.props.auth.school.school_category == 'private'"
                  >
                    <inertia-link
                      :href="'/admission/client/bece/school-payment-history'"
                    >
                      <button class="btn btn-warning">
                        View Payment History
                      </button>
                    </inertia-link>
                  </div>
                  <div class="col-md-12">
                    <VueElementLoading
                      :active="BeceStudentloading"
                      spinner="line-scale"
                      color="var(--primary)"
                    />
                    <table class="table table-bordered">
                      <tr>
                        <th>#</th>
                        <th>
                          <input
                            type="checkbox"
                            v-model="selectAll"
                            ref="rolesSelected"
                            @change="calcSelected"
                          />
                        </th>
                        <th>Basic Info</th>

                        <th>App Status</th>
                      </tr>
                      <tr v-for="(app, index) in applicants" :key="app.user_id">
                        <th>{{ index + 1 }}</th>
                        <th>
                          <input
                            type="checkbox"
                            v-model="selected"
                            :value="app.user_id"
                            number
                            :name="'check' + index"
                            @change="calcSelected"
                          />
                        </th>
                        <th>
                          <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                              <div class="widget-content-left mr-3">
                                <img
                                  width="42"
                                  height="50"
                                  :src="app.image"
                                  alt=""
                                  class="rounded"
                                />
                              </div>
                              <div class="widget-content-left">
                                <div class="widget-heading">
                                  {{
                                    app.lname +
                                    " " +
                                    app.fname +
                                    " " +
                                    app.mname
                                  }}
                                </div>
                                <div class="widget-subheading">
                                  {{ app.gender }}, {{ app.dob }}
                                </div>
                              </div>
                              <div class="widget-content-right">
                                <div class="badge badge-danger">
                                  {{ app.userid }}
                                </div>
                              </div>
                            </div>
                          </div>
                        </th>

                        <th>
                          <div
                            class="menu-header-btn-pane pt-1"
                            v-if="app.form_submit_status == 'pending'"
                          >
                            <div class="badge badge-danger">
                              Application Not Completed
                            </div>
                          </div>
                          <div class="menu-header-btn-pane pt-1" v-else>
                            <div class="badge badge-success">
                              Application Completed
                            </div>
                          </div>
                        </th>
                      </tr>
                    </table>
                  </div>
                </div>
                <div class="row" v-else>
                  <VueElementLoading
                    :active="BeceStudentloading"
                    spinner="line-scale"
                    color="var(--primary)"
                  />
                  <div class="col-12 alert alert-info text-center">
                    <h5>You have no Application created yet</h5>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- </form> -->
    </div>
    <div class="alert alert-danger" v-else>
      <h2 class="text-center">Admission Closed</h2>
    </div>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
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
  props: {
    my_modal: Object,
    admission: {},
    applicants: {},
    countIsPaid: [],
    countIsPaidYes: [],
    applicantsCount: 0,
    BeceStudentloading: false,
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
  },
  data() {
    return {
      loading: false,
      form_visibility: true,
      searchLoading: false,
      tableStatus: false,
      confirm: false,
      localGovt: {},
      schools: {},
      count: 0,
      selected: [],
      calculateSelected: [],
      form: {
        lname: "",
        mname: "",
        fname: "",
        gender: "",
        dob: "",
        image: "",
        admission_id: "",
        address: "",
        prev_sch_id: "",
        type: "ce",
        admYear: "",
        fileName: "",
      },
      fileExt: "",
      fileType: "",
      fileName: "",
      file: "",
      errorMsg: "",
      details: false,
      newFile: "",
    };
  },
  methods: {
    createAccount() {
      this.loading = true;
      this.form.admSession = this.$page.props.active_session.id;
      axios
        .post(route("admission.client.ce.create_application"), this.form)
        .then((res) => {
          if (res.data.status) {
            toastr["success"]("Account Created Successfully", "Success");
            this.closeMe();
            this.$emit("applicant-created");
          } else {
            this.errorMsg = res.data.message;
          }
        })
        .catch((err) => {
          this.$swal("Error", err.response.data.message, "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    calcSelected() {
      this.calculateSelected = this.selected;
    },

    downloadStudentsTemplate() {
      this.loading = true;
      axios({
        url: this.route("admission.client.bece.downloadCsv"),
        method: "post",
        data: {
          data: this.$page.props.auth.school,
        },
        responseType: "blob",
      })
        .then((response) => {
          if (response.status == 260) {
            return this.$swal({
              icon: "error",
              title: "Error...",
              html: "Selected class doesnt have a class arm",
            });
          }
          var fileURL = window.URL.createObjectURL(new Blob([response.data]));
          var fileLink = document.createElement("a");

          fileLink.href = fileURL;

          fileLink.setAttribute(
            "download",
            this.$page.props.active_session.session.session_name +
              "_" +
              this.$page.props.auth.school.school_name +
              "_BECE_student_template.xlsx"
          );
          document.body.appendChild(fileLink);

          fileLink.click();
        })
        .catch(() => {})
        .finally(() => (this.loading = false));
    },

    closeMe() {
      this.my_modal.hide("create-card");
    },

    clearDetails() {
      this.details = false;
      this.confirm = false;
    },

    confirmDetails() {
      this.confirm = true;
    },

    getSchDetails(sch) {
      this.form.prev_sch_id = sch.id;
      this.form.prev_sch_name = sch.school_name;
      this.form.prev_sch_address = sch.address;
      this.form.prev_sch_category = sch.school_category;
    },

    fetchMoestLgas() {
      let url = this.route("api.get_moest_lga");
      axios.get(url).then((res) => {
        this.localGovt = res.data;
      });
    },

    getDetails(leaners_id) {
      this.searchLoading = true;
      this.tableStatus = false;
      axios
        .get(route("admission.getApplicantDetails", { leaners_id: leaners_id }))
        .then((res) => {
          if (res.data) {
            this.details = res.data;
            this.form.lname = res.data.lname;
            this.form.mname = res.data.mname;
            this.form.fname = res.data.fname;
            this.form.gender = res.data.sex;
            this.form.dob = res.data.dob;
            this.form.image = res.data.image;
            this.form.admission_id = this.admission_id;
            this.form.address = res.data.address;
            this.form.prev_sch_name = res.data.school_name;
            this.form.prev_sch_id = res.data.school_id;
            this.form.prev_sch_lga_id = res.data.state_lga_id;
            this.form.prev_sch_head_teacher = res.data.prev_sch_head_teacher;
            this.form.prev_sch_address = res.data.school_address;
            this.form.prev_sch_category = res.data.school_category;
            this.form.type = "Screening Test";
          } else
            toastr.error(
              "User with the id " + leaners_id + " does not exist",
              "Ooops!!!"
            );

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

    importStudent() {
      this.loading = true;
      this.$swal({
        icon: "warning",
        title: "Import Student",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          let uri = this.route("learners_enrollment.bece.client.import", {
            school_id: this.$page.props.auth.school.id,
          });
          axios
            .post(uri, { admission: this.admission })
            .then((res) => {
              toastr["success"]("Students Imported successfully", "Success");
              this.$emit("student-imported");
              this.closeMe();
            })
            .catch((err) => {})
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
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
      this.newFile = file;
    },

    uploadStudentData() {
      this.loading = true;
      let form = new FormData();
      form.append("school_id", this.$page.props.auth.school.id);
      form.append("admission_id", this.admission.id);
      form.append("file", this.newFile);
      axios({
        url: this.route("admission.client.bece.upload-multiple-student"),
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
                this.$emit("student-imported");
                toastr.success("Student uploaded Successfully");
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
        .finally(() => {
          this.loading = false;
        });
    },
    selectFile() {
      const elem = this.$refs.myFile;
      elem.click();
    },

    getPrimarySchools(lga_id) {
      this.loading = true;
      let uri = this.route("core.structure.school.primary", {
        lga_id,
        school_type_id: 1,
      });
      axios
        .post(uri)
        .then((res) => {
          if (res.data.status) {
            this.schools = res.data.data;
          }
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },

    makePayment(data) {
      if (this.selected.length) {
        this.$inertia
          .post(route("learners_enrollment.bece.client.payment"), {
            selectedApplicant: this.selected,
            admission: this.admission,
          })
          .then((res) => {
            this.payWithAutocredit(res.data.data);
          })
          .catch((err) => {
            // this.$swal("Error", "Network Issue.Pls try again ", "error");
          })
          .finally(() => {
            this.loading = false;
          });
      } else {
        toastr["error"](
          "Please Select at least one student for payment",
          "Error"
        );
      }
    },
    payWithAutocredit($data, $this) {
      let request_id = $data.request_id;

      let handler = PayDirect.invoice({
        public_key: $data.public_key,
        order_id: request_id,
        customer: {
          first_name: $data.customer_fname,
          last_name: $data.customer_lname,
          email: $data.customer_email,
          phone: "" + $data.customer_phone + "",
        },
        due_date: "12/30/2016",
        fee_bearer: "merchant",

        items: [
          {
            item: "Bece Dossier",
            unit_cost: $data.amount,
            revenue_head_code: "REV_184745082686",
          },
        ],
        callback: function (response) {
          $this.loading = true;
          $this.loading = true;
          axios
            .post("/admission/admin/bece/view_dossier/callback-autocredit", {
              request_id: request_id,
            })
            .then((res) => {
              toastr["success"]("Payment  Successful", "Success");
              $this.preview_bece_result();
            })
            .catch((err) => {})
            .finally(() => {
              $this.loading = false;
            });
        },
        onClose: function () {
          location.reload();
        },
      });
      handler.openIframe();
    },

    fetchPayHistory(applicant_id) {
      this.loading = true;
      axios
        .post(
          route("admission.client.bece.fetch_bece_payment_history", {
            user_id: applicant_id,
          })
        )
        .then((res) => {
          this.history = res.data;
        })
        .catch((err) => {
          this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
  },
  mounted() {
    this.form.admission = this.admission;
    this.fetchMoestLgas();
  },
  computed: {
    selectAll: {
      get: function () {
        return this.applicants
          ? this.selected.length == this.applicants.length
          : false;
      },
      set: function (value) {
        var selected = [];
        if (value) {
          this.applicants.forEach(function (applicant) {
            if (applicant.is_paid == "no") selected.push(applicant.user_id);
          });
        }

        this.selected = selected;
      },
    },
  },
};
</script>

<style>
</style>
