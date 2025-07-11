<template>
  <div class="main-card card">
    <form @submit.prevent="createApplicantAccount" v-if="form_visibity">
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
                <span class="input-group-text">School Name</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.prev_sch_name"
                required
              />
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">School Address</span>
              </div>
              <textarea
                name=""
                class="form-control"
                v-model="form.prev_sch_address"
                required
              ></textarea>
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
                v-model="form.prev_sch_email"
                required
              />
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">School Phone number</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.prev_sch_phone"
                required
              />
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Surname</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.lname"
                required
              />
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">First Name</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.fname"
                required
              />
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Middle Name</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.mname"
                required
              />
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Gender</span>
              </div>
              <select class="form-control custom-select" v-model="form.gender">
                <option value="">-- choose --</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
              </select>
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Date of Birth</span>
              </div>
              <input
                type="date"
                class="form-control"
                v-model="form.dob"
                required
              />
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
            <button type="submit" class="btn btn-primary btn-sm">Create</button>
          </div>
        </div>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
export default {
  props: {
    my_modal: Object,
    admission: {},
    paymentSlotId: String,
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
  },
  data() {
    return {
      loading: false,
      form_visibity: true,
      searchLoading: false,
      tableStatus: false,
      getSchoolLoading: false,
      confirm: false,
      localGovt: {},
      present_school: {},
      school_type: {},
      ogunLgas: {},
      schools: {},
      filters: {},
      schoolOne: {},
      message: "",
      classStatus: false,
      schoolClasses: [],
      class_info: {},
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
        type: "school_transfer",
        admYear: "",
      },
      errorMsg: "",
      details: false,
      status: false,
      dataVal: {},
    };
  },
  watch: {
    status: {
      handler: function (val) {
        this.makePayment(this.dataVal);
      },
    },
  },
  methods: {
    createApplicantAccount() {
      this.loading = true;
      this.form.admSession = this.$page.props.active_session.id;
      this.form.paymentSlotId = this.paymentSlotId;
      this.form.class_info = this.class_info;
      axios
        .post(
          route(
            "admission.transfer_placement.school_transfer.create_application_private"
          ),
          this.form
        )
        .then((res) => {
          toastr["success"]("Account Created Successfully", "Success");
          // this.status=true;
          this.closeMe();
          this.$emit("applicant-created");
          this.dataVal = res.data.data;
        })
        .catch((err) => {
          // if(err.response.status == 405)
          this.$swal("Error", err.response.data.message, "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    fetchOgunLga() {
      axios
        .get("/api/state/lgas/27")
        .then((res) => {
          this.ogunLgas = res.data;
        })
        .catch((err) => {});
    },

    makePayment(recs) {
      axios
        .post(
          route("admission.school_transfer.transactions.create_transaction"),
          recs
        )
        .then((res) => {
          // this.payWithAutocredit(res.data)
        })
        .catch((err) => {
          // this.$swal("Error", err.response.data.message, "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    payWithAutocredit($data) {
      let request_id = $data.request_id;

      let handler = PayDirect.invoice({
        public_key: $data.public_key,
        order_id: request_id,
        customer: {
          first_name: '"' + $data.customer_fname + '"',
          last_name: '"' + $data.customer_lname + '"',
          email: $data.customer_email,
          phone: '"' + $data.customer_phone + '"',
        },
        due_date: "12/30/2016",
        fee_bearer: "client",
        items: [
          {
            item: "School Transfer Payment",
            unit_cost: $data.amount,
            revenue_head_code: "REV_636347811211",
          },
        ],
        callback: function (response) {
          $this.loading = true;
          $this.loading = true;
          axios
            .post(
              "/admission/transfer_placement/school_transfer/transactions/callback-autocredit",
              { request_id: request_id }
            )
            .then((res) => {
              this.closeMe();
              this.$emit("applicant-created");
              toastr["success"]("Payment  Successful", "Success");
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
    closeMe() {
      this.my_modal.hide("create-card");
    },

    clearDetails() {
      this.details = false;
      this.confirm = false;
      this.form.lname = null;
      this.form.mname = null;
      this.form.fname = null;
      this.form.gender = null;
      this.form.dob = null;
      this.form.image = null;
      this.form.admission_id = this.admission_id;
      this.form.address = null;
      this.form.prev_sch_name = null;
      this.form.prev_sch_id = null;
      this.form.prev_sch_lga_id = null;
      this.form.prev_sch_head_teacher = null;
      this.form.prev_sch_address = null;
      this.form.prev_sch_category = null;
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

      axios
        .get(
          route("admission.getApplicantDetailTransfer", {
            leaners_id: leaners_id,
          })
        )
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
            this.form.prev_sch_email = res.data.school_email;
            this.form.prev_sch_phone = res.data.school_phone;
            this.form.p_full_name =
              res.data.user_guardian != null
                ? res.data.user_guardian.guardianInfo.fname +
                  " " +
                  res.data.user_guardian.guardianInfo.lname
                : null;
            this.form.p_phone =
              res.data.user_guardian != null
                ? res.data.user_guardian.guardianInfo.phone
                : null;
            this.form.p_address =
              res.data.user_guardian != null
                ? res.data.user_guardian.guardianInfo.address
                : null;
            this.form.type = "School Transfer";
          } else
            toastr.error(
              "User with the id " + leaners_id + " does not exist",
              "Ooops!!!"
            );

          this.searchLoading = false;
        })
        .catch((err) => {
          this.details = false;
          this.$swal("Error", err.response.data, "error");
        })
        .finally(() => {
          this.searchLoading = false;
        });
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

    getSchoolChoiceOne() {
      if (
        this.filters.lga &&
        this.filters.school_type_id &&
        this.filters.school_category
      ) {
        this.getSchoolLoading = true;
        this.filters.admission_id = this.admission.id;
        axios
          .post(
            this.route(
              "admission.transfer_placement.school_transfer.get_flagship_schools"
            ),
            { filters: this.filters }
          )
          .then((res) => {
            this.schoolOne = res.data;
          })
          .catch((err) => {})
          .finally(() => {
            this.getSchoolLoading = false;
          });
      }
    },

    getSchoolType() {
      var url = this.route("core.structure.school.type");
      axios
        .get(url)
        .then((res) => {
          this.school_type = res.data.data;
          // .filter(el => el.id != 1 && el.id != 3) ;
        })
        .catch((err) => {});
    },

    getSchoolClass(id) {
      axios
        .get(
          this.route("admission.transfer_placement.spa.get_school_classes", {
            school_id: id,
          })
        )
        .then((res) => {
          if (
            this.filters.school_type_id === 2 ||
            this.filters.school_type_id === 4
          ) {
            this.schoolClasses = res.data.data.filter(
              (schclass) => schclass.name != "JSS 1"
            );
          } else {
            this.schoolClasses = res.data.data;
          }
          if (this.form.transfer_placement)
            this.form.proposed_class =
              this.form.transfer_placement.proposed_class_id;
        })
        .catch((err) => {})
        .finally(() => {
          this.getSchoolThreeLoading = false;
        });
    },

    checkIfQuotaAvailable() {
      this.class_info = {
        school_id: this.form.sch_choice_one,
        class_id: this.form.proposed_class,
        admission_id: this.admission.id,
      };
      axios
        .post(this.route("admission.checkQuota"), this.class_info)
        .then((res) => {
          this.classStatus = true;
          this.message = res.data.message;
        })
        .catch((err) => {
          this.message = err.response.data.message;
          this.classStatus = false;
        })
        .finally(() => {
          this.getSchoolThreeLoading = false;
        });
    },
  },
  watch: {
    "form.sch_choice_one": {
      handler: function (val) {
        this.getSchoolClass(val);
      },
    },
  },
  mounted() {
    if (this.admission.apply_status == "active") {
      this.form_visibity = true;
      this.form.admission_id = this.admission.id;
    } else {
      this.form_visibity = false;
      this.$swal("Error", "Admission is closed", "error");
    }
    this.form.admission = this.admission;
    this.fetchMoestLgas();
    this.fetchOgunLga();
    this.getSchoolType();
  },
};
</script>

<style>
</style>
