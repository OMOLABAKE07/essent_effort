<template>
  <div class="main-card card">
    <form @submit.prevent="updateAdmission">
      <VueElementLoading
        :active="loading"
        :text="loading_text"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 mb-3 alert alert-info" v-if="skill_area">
            <strong>NOTE:</strong>
            Manage Payment can be set alongside the Skill Area setup, Kindly
            select the session then attach payments to it
          </div>
          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Schedule</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="admission_details.schedule_id"
              >
                <option value="">--select session--</option>
                <option v-for="s in schedules" :value="s.id" :key="s.id">
                  {{
                    s.payment_name.name +
                    "/" +
                    s.payment_revenue.revenue_name +
                    "/" +
                    s.payment_gateway.name +
                    " - " +
                    s.amount
                  }}
                </option>
              </select>
              <div class="input-group-append">
                <button
                  class="btn btn-primary"
                  type="button"
                  @click="addToSelected(admission_details.schedule_id)"
                >
                  add
                </button>
              </div>
            </div>
          </div>
          <div class="col-md-12 mb-3" v-if="selected_schedules.length">
            <table class="table table-boderless">
              <thead>
                <tr>
                  <th>S/N</th>
                  <th>Schedule</th>
                  <th>Amount</th>
                  <th>Action</th>
                </tr>
              </thead>
              <draggable
                v-model="selected_schedules"
                tag="tbody"
                handle=".handle"
              >
                <tr v-for="(sch, i) in selected_schedules" :key="i">
                  <td style="cursor: move" class="handle">
                    <font-awesome-icon icon="sort" /> &nbsp;
                    {{ i + 1 }}
                  </td>
                  <td>
                    {{
                      sch.payment_name.name +
                      "/" +
                      sch.payment_revenue.revenue_name +
                      "/" +
                      sch.payment_gateway.name
                    }}
                  </td>
                  <td>{{ sch.amount }}</td>
                  <td>
                    <button
                      class="btn btn-outline-danger"
                      type="button"
                      @click="delPayment(i)"
                    >
                      <div class="fa fa-trash text-danger" title="delete"></div>
                    </button>
                  </td>
                </tr>
              </draggable>
            </table>
            <div class="text-right">
              <button
                class="btn btn-primary"
                v-if="skill_area"
                @click="updateAdmissionPayment"
              >
                Update Skill Area Payment
              </button>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";
import draggable from "vuedraggable";
import VueElementLoading from "vue-element-loading";
import VueMask from "v-mask";
import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faSort,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faSort
);
export default {
  props: ["my_modal"],
  props: {
    my_modal: Object,
    skill_area: Object | Array,
  },
  components: {
    "font-awesome-icon": FontAwesomeIcon,
    VueMask,
    VueElementLoading,
    toastr,
    draggable,
  },
  data() {
    return {
      admission_details: {
        selected_schedules: [],
      },
      sessions: {},
      errors: null,
      loading: false,
      loading_text: "wait",
      schedules: {},
      selected_schedules: [],
    };
  },

  methods: {
    getAllSchedule() {
      this.loading = true;
      this.loading_text = "fetching Schedules please wait..";
      axios
        .get(route("learners_enrollment.get_schedule"))
        .then((res) => {
          this.schedules = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
    addToSelected(schedule_id) {
      var checkifExist = this.selected_schedules.find(function (ele) {
        return ele.id == schedule_id;
      });
      if (checkifExist) {
        toastr.error("Schedule already exist");
        return false;
      }
      var allSchedules = this.schedules;
      var selected = allSchedules.find(function (ele) {
        return ele.id == schedule_id;
      });
      this.selected_schedules = [selected];
      toastr.success("Schedule added");
    },
    updateAdmission() {
      this.loading = true;
      this.loading_text = "Updating admission. Please with...";
      axios
        .put(
          route("learners_enrollment.bece.admin.setup.update_admission", {
            admission_id: this.current_admission.id,
          }),
          this.admission_details
        )
        .then((res) => {
          toastr.success(res.data.message);
          this.$emit("admission-updated");
          this.closeMe();
        })
        .catch((err) => {
          toastr["error"](err.response.data.message);
        })
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
    delPayment(index) {
      this.selected_schedules.splice(index, 1);
    },
    closeMe() {
      this.$page.errors = {};
      this.my_modal.hide("manage-payments");
    },
    updateAdmissionPayment() {
      // return console.log(this.selected_schedules, 2222);

      this.loading = true;
      this.loading_text = "Updating Skill Area payment. Please with...";
      axios
        .put(
          route("ogsq.skill_area.payment.set_payment", {
            skill_area_id: this.skill_area?.id,
          }),
          { skill_area_payment: this.selected_schedules }
        )
        .then((res) => {
          toastr.success(res.data.message);
          this.closeMe();
          this.$emit("admission-updated");
        })
        .catch((err) => {
          toastr["error"](err.response.data.message);
        })
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
  },
  mounted() {
    console.log(this.current, 99);

    this.getAllSchedule();
  },
  // mounted() {
  //   if (this.admission) {
  //     this.getAllSchedule(this.admission.session_id);
  //     var myArr = [];
  //     this.admission.admission_payments.forEach((element) => {
  //       myArr.push(element.payment_schedule);
  //     });
  //     this.selected_schedules = myArr;
  //   }
  // },
  // watch: {
  //   session_data(newQuestion) {
  //     this.selected_schedules = [];
  //     this.getAllSchedule(newQuestion);
  //   },
  //   selected_schedules(newData, oldData) {
  //     this.$emit("admissionPaymentSelected", newData);
  //   },
  // },
};
</script>

<style>
</style>
