<template>
  <div class="main-card card">
    <form @submit.prevent="createApplicantAccount" v-if="form_visibity">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-body">
        <!-- <div class="alert alert-warning">
          <div class="row">
            <div class="col-12">
              <p class="font-weight-bold">Search for primary six applicant in  Ogun State.</p>
            </div>
            
          </div>
        </div> -->
        <div class="alert alert-info">
          <div class="row">
            <div class="col-6">
              <p class="font-weight-bold">
                What is your Current School category in Ogun State?
              </p>
            </div>
            <div class="col-6 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Present School</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="present_school"
                  @change="clearDetails"
                >
                  <option value="">-- choose --</option>
                  <option value="public">
                    From Private/Public Schools Within State
                  </option>
                  <!-- <option value="private">From Private Schools In Ogun State</option> -->
                  <option value="others">From Schools Outside State</option>
                </select>
              </div>
            </div>
          </div>
        </div>

        <div v-if="present_school == 'public'">
          <div class="alert alert-info">
            <p class="font-weight-bold">Please enter your Learner's Id</p>
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Learners Id</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.learners_id"
                required
              />
              <div class="input-group-append">
                <button
                  class="btn btn-primary"
                  v-if="searchLoading"
                  type="button"
                >
                  <span class="fa fa-spinner fa-spin"></span>
                </button>
                <button
                  class="btn btn-primary"
                  type="button"
                  v-else
                  @click.prevent="getDetails(form.learners_id)"
                >
                  Search
                </button>
              </div>
            </div>
          </div>

          <div v-if="details">
            <div class="row">
              <div class="col-md-3">
                <img :src="details.image" alt="" class="w-100" />
              </div>
              <div class="col-md-9">
                <table class="table table-bordered table-sm">
                  <tr>
                    <th>Fullname</th>
                    <th>
                      {{
                        details.lname +
                        " " +
                        details.fname +
                        " " +
                        details.mname
                      }}
                    </th>
                  </tr>
                  <tr>
                    <th>Date of Birth</th>
                    <th>{{ details.dob }}</th>
                  </tr>
                  <tr>
                    <th>Address</th>
                    <th>{{ details.address }}</th>
                  </tr>
                  <tr>
                    <th>School Name</th>
                    <th>{{ details.school_name }}</th>
                  </tr>
                  <tr>
                    <th>Gender</th>
                    <th>{{ details.sex }}</th>
                  </tr>
                </table>
              </div>
              <div class="col-12 my-2">
                <span class="mr-3 font-weight-bold"
                  >Please Confirm your details before you create an
                  account</span
                >
                <button
                  type="button"
                  class="mr-2 btn btn-link btn-sm"
                  @click.prevent="clearDetails"
                >
                  No
                </button>
                <button
                  type="button"
                  class="btn btn-primary btn-sm"
                  @click.prevent="confirmDetails"
                >
                  Yes it's me
                </button>
              </div>
            </div>
          </div>
          <div class="row mt-3" v-if="confirm">
            <div class="col-12">
              <h4>Select Preferred School</h4>
            </div>
            <div class="col-sm-4 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">L.G.A</span>
                </div>
                <select
                  @change="getSchoolChoiceOne()"
                  class="form-control custom-select"
                  v-model="filters.lga"
                >
                  <option value="">-- choose --</option>
                  <option v-for="lga in ogunLgas" :key="lga.id" :value="lga.id">
                    {{ lga.lganame }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-sm-4">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">School Type</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filters.school_type_id"
                  @change="getSchoolChoiceOne()"
                >
                  <option value="">-- choose type --</option>
                  <option
                    v-for="(typ, index) in school_type"
                    :key="index"
                    :value="typ.id"
                  >
                    {{ typ.type }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-sm-4">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">School Cat.</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filters.school_category"
                  @change="getSchoolChoiceOne()"
                >
                  <option value="">-- choose type --</option>
                  <option value="public">Public</option>
                  <option value="aprivate">A.Private</option>
                  <option value="uprivate">U.Private</option>
                </select>
              </div>
            </div>
            <div class="col-sm-8 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span
                    class="input-group-text"
                    v-if="getSchoolLoading == true"
                  >
                    <i class="fa fa-spinner fa-pulse fa-1x"></i>
                  </span>
                  <span class="input-group-text" v-else>School</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="form.sch_choice_one"
                  required
                >
                  <option value="">-- choose --</option>
                  <option
                    v-for="sch in schoolOne"
                    :key="sch.id"
                    :value="sch.id"
                  >
                    {{ sch.school_name }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-sm-4 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Class Sought:</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="form.proposed_class"
                  required
                  @change="checkIfQuotaAvailable()"
                >
                  <option value="">-- choose --</option>
                  <option
                    v-for="(c, i) in schoolClasses"
                    :key="i"
                    :value="c.id"
                  >
                    {{ c.name }} ({{ c.armname }})
                  </option>
                </select>
              </div>
            </div>
            <div class="col-12" v-if="message">
              <div class="alert alert-success text-center" v-if="classStatus">
                <h5>{{ message }}</h5>
              </div>
              <div class="alert alert-danger text-center" v-else>
                <h5>{{ message }}</h5>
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
            <button
              type="submit"
              class="btn btn-primary btn-sm"
              v-if="classStatus"
            >
              Create Account
            </button>
          </div>
        </div>
        <div class="row" v-if="present_school == 'others'">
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
          <div class="row mt-3" v-if="confirm">
            <div class="col-12">
              <h4>Select Preferred class</h4>
            </div>
            <div class="col-sm-4 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">L.G.A</span>
                </div>
                <select
                  @change="getSchoolChoiceOne()"
                  class="form-control custom-select"
                  v-model="filters.lga"
                >
                  <option value="">-- choose --</option>
                  <option v-for="lga in ogunLgas" :key="lga.id" :value="lga.id">
                    {{ lga.lganame }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-sm-4">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">School Type</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filters.school_type_id"
                  @change="getSchoolChoiceOne()"
                >
                  <option value="">-- choose type --</option>
                  <option
                    v-for="(typ, index) in school_type"
                    :key="index"
                    :value="typ.id"
                  >
                    {{ typ.type }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-sm-4">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">School Cat.</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filters.school_category"
                  @change="getSchoolChoiceOne()"
                >
                  <option value="">-- choose type --</option>
                  <option value="public">Public</option>
                  <option value="aprivate">A.Private</option>
                  <option value="uprivate">U.Private</option>
                </select>
              </div>
            </div>
            <div class="col-sm-8 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span
                    class="input-group-text"
                    v-if="getSchoolLoading == true"
                  >
                    <i class="fa fa-spinner fa-pulse fa-1x"></i>
                  </span>
                  <span class="input-group-text" v-else>School</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="form.sch_choice_one"
                  required
                >
                  <option value="">-- choose --</option>
                  <option
                    v-for="sch in schoolOne"
                    :key="sch.id"
                    :value="sch.id"
                  >
                    {{ sch.school_name }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-sm-4 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Class Sought:</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="form.proposed_class"
                  required
                  @change="checkIfQuotaAvailable()"
                >
                  <option value="">-- choose --</option>
                  <option
                    v-for="(c, i) in schoolClasses"
                    :key="i"
                    :value="c.id"
                  >
                    {{ c.name }} ({{ c.armname }})
                  </option>
                </select>
              </div>
            </div>
            <div class="col-12" v-if="message">
              <div class="alert alert-success text-center" v-if="classStatus">
                <h5>{{ message }}</h5>
              </div>
              <div class="alert alert-danger text-center" v-else>
                <h5>{{ message }}</h5>
              </div>
            </div>
          </div>
          <div class="row p-3">
            <div class="col-12">
              <h4>Select Preferred class</h4>
            </div>
            <div class="col-sm-4 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">L.G.A</span>
                </div>
                <select
                  @change="getSchoolChoiceOne()"
                  class="form-control custom-select"
                  v-model="filters.lga"
                >
                  <option value="">-- choose --</option>
                  <option v-for="lga in ogunLgas" :key="lga.id" :value="lga.id">
                    {{ lga.lganame }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-sm-4">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">School Type</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filters.school_type_id"
                  @change="getSchoolChoiceOne()"
                >
                  <option value="">-- choose type --</option>
                  <option
                    v-for="(typ, index) in school_type"
                    :key="index"
                    :value="typ.id"
                  >
                    {{ typ.type }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-sm-4">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">School Cat.</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filters.school_category"
                  @change="getSchoolChoiceOne()"
                >
                  <option value="">-- choose type --</option>
                  <option value="public">Public</option>
                  <option value="aprivate">A.Private</option>
                  <option value="uprivate">U.Private</option>
                </select>
              </div>
            </div>
            <div class="col-sm-8 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span
                    class="input-group-text"
                    v-if="getSchoolLoading == true"
                  >
                    <i class="fa fa-spinner fa-pulse fa-1x"></i>
                  </span>
                  <span class="input-group-text" v-else>School</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="form.sch_choice_one"
                  required
                >
                  <option value="">-- choose --</option>
                  <option
                    v-for="sch in schoolOne"
                    :key="sch.id"
                    :value="sch.id"
                  >
                    {{ sch.school_name }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-sm-4 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Class Sought:</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="form.proposed_class"
                  @change="checkIfQuotaAvailable()"
                  required
                >
                  <option value="">-- choose --</option>
                  <option
                    v-for="(c, i) in schoolClasses"
                    :key="i"
                    :value="c.id"
                    v-if="c.name == 'JSS 1'"
                  >
                    {{ c.name }} ({{ c.armname }})
                  </option>
                </select>
              </div>
            </div>
            <div class="col-12" v-if="message">
              <div class="alert alert-success text-center" v-if="classStatus">
                <h5>{{ message }}</h5>
              </div>
              <div class="alert alert-danger text-center" v-else>
                <h5>{{ message }}</h5>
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
            <button
              type="submit"
              class="btn btn-primary btn-sm"
              v-if="classStatus"
            >
              Create
            </button>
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
      confirm: false,
      localGovt: {},
      present_school: {},
      schools: {},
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
      ogunLgas: {},
      message: "",
      filters: {},
      schoolOne: {},
      schoolClasses: [],
      classStatus: false,
      getSchoolLoading: false,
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
    fetchOgunLga() {
      axios
        .get("/api/state/lgas/27")
        .then((res) => {
          this.ogunLgas = res.data;
        })
        .catch((err) => {});
    },
    getSchoolType() {
      var url = this.route("core.structure.school.type");
      axios
        .get(url)
        .then((res) => {
          this.school_type = res.data.data.filter(
            (el) => el.id == 2 || el.id == 4 || el.id == 5
          );
          // .filter(el => el.id != 1 && el.id != 3) ;
        })
        .catch((err) => {});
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
    getSchoolClass(id) {
      axios
        .get(
          this.route("admission.transfer_placement.spa.get_school_classes", {
            school_id: id,
          })
        )
        .then((res) => {
          this.schoolClasses = res.data.data.filter(
            (schclass) => schclass.name == "JSS 1"
          );
          // this.schoolClasses = res.data.data;
          if (this.form.transfer_placement)
            this.form.proposed_class =
              this.form.transfer_placement.proposed_class_id;
        })
        .catch((err) => {})
        .finally(() => {
          this.getSchoolThreeLoading = false;
        });
    },
    createApplicantAccount() {
      this.loading = true;
      this.form.admSession = this.$page.props.active_session.id;
      this.form.paymentSlotId = this.paymentSlotId;
      if (this.form.image == null)
        this.form.image =
          "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848";
      axios
        .post(
          route(
            "admission.transfer_placement.special_placement.create_application"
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
        fee_bearer: "merchant",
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
          route(
            "admission.transfer_placement.special_placement.get_pry_six_applicant",
            { leaners_id: leaners_id }
          )
        )
        .then((res) => {
          if (res.data) {
            // if(res.data.school_category != 'public'){
            // // toastr.error("Ooops!!! User with the id "+leaners_id+" is not in a public school");
            // this.searchLoading = false;
            // this.$swal("Error", "Ooops!!! User with the id "+leaners_id+" does not exist or is not a primary six student", "error");

            // }else{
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
            this.form.type = "Special Placement";
            // }
          }
        })
        .catch((err) => {
          this.details = false;
          this.$swal(
            "Error",
            "User with the id " +
              leaners_id +
              " is not in Primary six or does not exist on OGSERA, double check the leaner ID is in primary 6 or exist on OGSERA",
            "error"
          );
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
    this.fetchMoestLgas();
    this.fetchOgunLga();
    this.getSchoolType();
  },
};
</script>

<style>
</style>
