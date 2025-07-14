<template>
  <div>
    <!-- <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title> -->
    <div class=" mb-5">
      <div class="row card-body">
        <div class="col-sm-4 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Admission</span>
            </div>
            <select class="form-control custom"
                v-model="form.admission_id"
                @change="getConfig()"
              >
                <option value="">--select admission--</option>
                <option  v-for="(adm, i) in bece_admissions" :key="i" :value="adm.id">{{adm.session.session_name+'|'+adm.admission_name}}</option>
            </select>
          </div>
        </div>

        <div class="col-sm-4 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Use cummulative passmark</span>
            </div>
            <select
              class="form-control custom-select"
              v-model="form.use_mark"
              @change="getConfig()"
            >
              <option value="">-- Select --</option>
              <option value="yes">Yes</option>
              <option value="no">No</option>
            </select>
          </div>
        </div>
      </div>
    </div>
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <div
      class="card mt-5"
      v-if="form.use_mark === 'yes' && form.admission_id != '' "
    >
      <div class="card-body col-12">
        <form @submit.prevent="SubmitPassmark">
          <div class="container row">
            <div class="col-sm-4 col-12 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">passmark (%)</span>
                </div>
                <input
                  type="number"
                  class="form-control"
                  v-model="cummulative_mark"
                  required
                />
              </div>
            </div>
            <div class="col-sm-4 mb-3">
              <button type="submit" class="btn btn-success">Submit</button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <div
      class="card mt-5"
      v-if="form.use_mark === 'no' && form.admission_id != ''"
    >
      <div class="card-body">
        <table
          class="
            table
            table-sm
            table-striped
            table-bordered
            table-hover
            table-responsive-sm
          "
        >
          <thead>
            <tr>
              <th width="4%">#</th>
              <th width="10%">Subject Type</th>
              <th width="10%">Total Subjects</th>
              <th width="10%">Pass Mark</th>
              <th width="61%">Subjects</th>
              <th width="5%">Action</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td>
              <td>Compulsory</td>
              <td v-if="compulsory.total_subj" class="text-center">
                {{ compulsory.total_subj }}
              </td>
              <td v-else class="text-center">-</td>
              <td v-if="compulsory.pass_mark" class="text-center">
                {{ compulsory.pass_mark }}
              </td>
              <td v-else class="text-center">-</td>
              <td v-if="compulsory.subjects.length">
                <small v-for="(sub, index) in compulsory.subjects" :key="index">
                  <b-badge variant="secondary">{{ sub.subject_name }}</b-badge>
                  &nbsp;
                </small>
              </td>
              <td v-else>
                <small>
                  <b-badge variant="warning">No Subject Selected</b-badge>
                  &nbsp;
                </small>
              </td>

              <td>
                <div
                  class="
                    btn-actions-pane-right
                    text-capitalize
                    actions-icon-btn
                  "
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
                        @click="showModal('compulsory')"
                      >
                        <i
                          class="pe-7s-config icon-gradient bg-secondary mr-2"
                        ></i>
                        <span>Edit </span>
                      </button>
                    </div>
                  </b-dropdown>
                </div>
              </td>
            </tr>
            <tr>
              <td>2</td>
              <td>Elective</td>
              <td v-if="elective.total_subj" class="text-center">
                {{ elective.total_subj }}
              </td>
              <td v-else class="text-center">-</td>
              <td v-if="elective.pass_mark" class="text-center">
                {{ elective.pass_mark }}
              </td>
              <td v-else class="text-center">-</td>
              <td v-if="elective.subjects.length">
                <small v-for="(sub, index) in elective.subjects" :key="index">
                  <b-badge variant="secondary">{{ sub.subject_name }}</b-badge>
                  &nbsp;
                </small>
              </td>
              <td v-else>
                <small>
                  <b-badge variant="warning">No Subject Selected</b-badge>
                  &nbsp;
                </small>
              </td>
              <td>
                <div
                  class="
                    btn-actions-pane-right
                    text-capitalize
                    actions-icon-btn
                  "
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
                        @click="showModal('elective')"
                      >
                        <i
                          class="pe-7s-config icon-gradient bg-secondary mr-2"
                        ></i>
                        <span>Edit </span>
                      </button>
                    </div>
                  </b-dropdown>
                </div>
              </td>
            </tr>
            <tr>
              <td>3</td>
              <td>Trade</td>
              <td v-if="trade.total_subj" class="text-center">
                {{ trade.total_subj }}
              </td>
              <td v-else class="text-center">-</td>
              <td v-if="trade.pass_mark" class="text-center">
                {{ trade.pass_mark }}
              </td>
              <td v-else class="text-center">-</td>
              <td v-if="trade.subjects.length">
                <small v-for="(sub, index) in trade.subjects" :key="index">
                  <b-badge variant="secondary">{{ sub.subject_name }}</b-badge>
                  &nbsp;
                </small>
              </td>
              <td v-else>
                <small>
                  <b-badge variant="warning">No Subject Selected</b-badge>
                  &nbsp;
                </small>
              </td>
              <td>
                <div
                  class="
                    btn-actions-pane-right
                    text-capitalize
                    actions-icon-btn
                  "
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
                        @click="showModal('trade')"
                      >
                        <i
                          class="pe-7s-config icon-gradient bg-secondary mr-2"
                        ></i>
                        <span>Edit</span>
                      </button>
                    </div>
                  </b-dropdown>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <!-- Edit promotion settings  -->
    <b-modal :id="'edit-promotion'" hide-footer>
      <template v-slot:modal-title>
        Edit Promotion settings for {{ subj_type }} Subjects
      </template>
      <editpromotion
        :my_modal="this.$bvModal"
        :prog_id="form.prog_id"
        :admission_id="form.admission_id"
        :subj_type="subj_type"
        @promotionEdited="getConfig"
      />
    </b-modal>
  </div>
</template>

<script>

import toastr from "toastr";
// import Main from "@/Layout/Wrappers/baseLayout";
import VueElementLoading from "vue-element-loading";
import Pagination from "@/Layout/Components/Pagination.vue";
import PageTitle from "@/Layout/Components/PageTitle";
import editpromotion from "./EditPromotion";
import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
  components: {
    PageTitle,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    Pagination,
    editpromotion,
  },
//   layout: (h, page) => h(Main, [page]),
  data() {
    return {
      subj_type: "",
      loading: false,
      programmes: {},
      subschid: this.$cookies.get("current_sub_school"),
      heading: "EDUMOEST - Result Setup ",
      subheading: "Result Settings",
      icon: "vsm-icon pe-7s-tools",
      // filter: {
      //   prog_id: "",
      //   ses_id: '',
      // },
      admissions: "",
      cummulative_mark: "",
      form: new Form({
        admission_id: "",
        use_mark: "",
      }),
      compulsory: {
        total_subj: "",
        pass_mark: "",
        subjects: [],
      },
      elective: {
        total_subj: "",
        pass_mark: "",
        subjects: [],
      },
      trade: {
        total_subj: "",
        pass_mark: "",
        subjects: [],
      },
      school_type: [],
      config: {},
      bece_admissions: {}
    };
  },
  methods: {
    showModal(type) {
      this.subj_type = type;
      this.$bvModal.show("edit-promotion");
    },
    //get programmes
    getSchoolType() {
      var url = this.route("core.structure.school.type");
      axios
        .get(url)
        .then((res) => {
          this.school_type = res.data.data;
        })
        .catch((err) => {});
    },
    getActiveAdmissions(){
      let url = this.route('admission.getBeceAdmissions');
        axios.get(url)
        .then((res) => {
            this.bece_admissions = res.data
        })
    },
    getConfig() {
      if (
        this.form.use_mark != "" &&
        this.form.admission_id != ""
      ) {
        this.cummulative_mark = "";
        this.compulsory = {
          total_subj: "",
          pass_mark: "",
          subjects: [],
        };
        this.elective = {
          total_subj: "",
          pass_mark: "",
          subjects: [],
        };
        this.trade = {
          total_subj: "",
          pass_mark: "",
          subjects: [],
        };
        this.loading = true;
        axios
          .post(this.route("learners_enrollment.bece.admin.setup.result.promotion.config"), { form: this.form })
          .then((res) => {
            this.config = res.data;

            if (this.config.compulsory) {
              this.compulsory = this.config.compulsory;
            }
            if (this.config.elective) {
              this.elective = this.config.elective;
            }
            if (this.config.trade) {
              this.trade = this.config.trade;
            }
            this.cummulative_mark =
              this.config.cummulative_mark.cummulative_mark;
          })
          .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.loading = false;
          });
      }
    },
    SubmitPassmark() {
      if (this.cummulative_mark <= 100) {
        this.loading = true;
        axios
          .post(
            this.route("result.promotion.admin.save.cummulative", {
              form: this.form,
              cummulative_mark: this.cummulative_mark,
            })
          )
          .then(() => {
            this.loading = false;
            toastr.success("Operation succesful");
          })
          .catch((err) => {
            // this.$swal(
            //         "Not Saved",
            //         err.response.data.message,
            //         "error"
            //     );
            this.loading = false;
          });
      } else {
        swal("Sorry", "cummulative passmark more than 100%", "error");
      }
    },
  },
  mounted: function () {
    this.getActiveAdmissions();
    // this.form.admission_id = this.$page.props.active_session.session.id;
  },
};
</script>

<style scoped>
</style>
