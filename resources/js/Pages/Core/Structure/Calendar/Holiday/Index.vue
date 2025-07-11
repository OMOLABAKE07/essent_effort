<template>
  <div>
    <div class="main-card mb-3 mt-3 card shadow-none">
      <VueElementLoading
        :active="saveHolidayLoading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-header-tab card-header">
        <div
          class="card-header-title font-size-lg text-capitalize font-weight-normal"
        >
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
          Manage Holiday
        </div>
        <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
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
                @click="$bvModal.show('create-holiday')"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>Set Holiday</span>
              </button>
            </div>
          </b-dropdown>
        </div>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-sm-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Session Filter</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filters.session_id"
                @change="getHolidays(filters)"
              >
                <option value="">-- Select Session --</option>
                <option v-for="s in sessions" :key="s.id" :value="s.id">
                  {{ s.session_name }}
                </option>
              </select>
            </div>
          </div>
        </div>
        <table
          class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
          v-if="holidays && holidays.data && holidays.data.data && holidays.data.data.length > 0"
        >
          <thead>
            <tr>
              <th width="5%">#</th>
              <th width="10%">Session-Term</th>
              <th width="10%">Week Name</th>
              <th width="18%">Description</th>
              <th width="12%">Holiday Date</th>
              <th width="5%">Action</th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="(selected, index) in holidays.data.data"
              :key="selected.id"
            >
              <td>
                {{ index + 1 }}
              </td>

              <td>
                {{ selected.session_name + " - " + selected.term_name }}
              </td>
              <td>
                <div class="float-left">
                  {{ selected.week_name }}
                </div>
              </td>
              <td>
                <div class="float-left">
                  {{ selected.holiday_description }}
                </div>
              </td>
              <td>
                <div class="float-left">
                  {{ selected.holiday_date }}
                </div>
              </td>
              <td class="text-center">
                <i
                  class="text-danger fa fa-trash fa-1x"
                  @click="removeHoliday(selected.holiday_id)"
                  style="cursor: pointer"
                ></i>
              </td>
            </tr>
          </tbody>
        </table>
        <div class="alert alert-info text-center" v-else>
            <h3>No record found</h3>
          </div>
      </div>
      <div class="card-footer">
        <pagination
          :links="holidays && holidays.data && holidays.data.links"
          @fetchDataFrom="getNextPage($event)"
        ></pagination>
      </div>
    </div>

    <b-modal
      id="create-holiday"
      hide-footer
      size="xl"
      title="Create Session Term"
    >
      <CreateHoliday :my_modal="this.$bvModal" @saved="getHolidays" />
    </b-modal>
  </div>
</template>
<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import Pagination from "@/Layout/Components/Pagination";
import CreateHoliday from "./Partials/Create.vue";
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
  props: {
    my_modal: Object,
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    CreateHoliday,
    Spinner,
    Pagination,
  },

  data() {
    return {
      SessTermLoading: false,
      sessions: {},
      holidays: {},
      filters: {
        session_id: "",
      },
      loading: false,
      saveHolidayLoading: false,
    };
  },

  methods: {
    removeHoliday(holiday_id) {
      this.saveHolidayLoading = true;
      this.$swal({
        icon: "warning",
        title: "Delete Holiday",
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
          axios
            .post(
              this.route("core.structure.calendar.session.term.holiday.delete_holiday"),{id:holiday_id}
            )
            .then((res) => {
              this.$swal("Success", "Operation Successful", "success");
              this.getHolidays();
            })
            .catch((error) => {
              this.$swal("Error", error, "error");
              this.loading = false;
              this.errored = true;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.saveHolidayLoading = false;
        }
      });
    },
    getAllSession() {
      axios
        .get(this.route("core.structure.calendar.session.index"))
        .then((res) => {
          if (res.data.status) {
            this.sessions = res.data.data;
          }
        })
        .catch((err) => {
          swal("Error", "Unable to fetch all sessions", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getNextPage(k) {
      this.getHolidays(this.filters,k);
    },
    getHolidays(filters = null, url = false) {
      let uri = url ? url : this.route("core.structure.calendar.session.term.holiday.index");
      this.saveHolidayLoading = true;
      axios
        .post(
          uri,
          { filters: filters }
        )
        .then((res) => {
          this.holidays = res.data;
        })
        .catch((err) => {
          //   swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.saveHolidayLoading = false;
        });
    },
  },
  mounted() {
    this.getAllSession();
    this.getHolidays(this.filters);
  },
};
</script>