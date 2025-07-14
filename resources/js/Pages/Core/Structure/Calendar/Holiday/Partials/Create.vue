<template>
  <div class="main-card card">
    <VueElementLoading
      :active="saveHolidayLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="saveHoliday">
      <div class="card-body">
        <div class="row">
          <!-- <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Session</span>
              </div>
              <select
                class="custom-select form-control"
                v-model="form.session_id"
                @change="getTerm"
                required
              >
                <option value="">-- Select --</option>
                <option
                  v-for="session in sessions"
                  :key="session.id"
                  :value="session.id"
                >
                  {{ session.session_name }}
                </option>
              </select>
            </div>
          </div>
          <div class="col-sm-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Term</span>
              </div>
              <select
                class="custom-select form-control"
                v-model="form.term_id"
                required
              >
                <option value="">-- Select --</option>
                <option v-for="ter in terms" :value="ter.id" :key="ter.id">
                  {{ ter.term_name }}
                </option>
              </select>
              <has-error :form="form" field="term_id"></has-error>
            </div>
          </div> -->
          <div class="col-sm-12 mb-3">
            <div class="row">
              <div class="col-md-10">
                <div class="table-responsive">
                  <table
                    class="table table-sm table-striped table-bordered table-hover"
                  >
                    <tbody>
                      <tr v-for="(inp, i) in searchInputs" :key="'inp' + i">
                        <td>
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Date</span>
                            </div>
                            <input
                              type="date"
                              class="form-control d-block"
                              :id="`search${i}`"
                              v-model="inp.holiday_date"
                              required
                              style="display: block !important;"
                            />
                          </div>
                          <span v-if="error_mssg && error_mssg.index && error_mssg.index.includes(i)" class="text-danger">
                            {{ error_mssg && error_mssg.message[error_mssg.index.indexOf(i)] }}
                          </span>
                        </td>
                        <td>
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Description</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="inp.holiday_desc"
                              :id="`search${i}`"
                              required
                            />
                          </div>
                        </td>

                        <td
                          class="d-flex justify-content-center align-items-center"
                        >
                          <button
                            v-if="i > 0"
                            type="button"
                            @click="removeSearchResult(i, searchInputs)"
                            class="d-block d-md-none d-lg-none btn btn-danger mt-1 fa fa-trash"
                          ></button>
                        </td>
                        
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-md-2">
                <button
                  type="button"
                  @click="addSearchResult(searchInputs)"
                  class="btn btn-primary btn-sm float-right mr-2"
                >
                  <i class="mdi mdi-plus-circle" aria-hidden="true"></i>
                  Add More
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <button type="submit" class="btn btn-primary btn-sm">
          Create Holiday
        </button>
      </div>
    </form>
  </div>
</template>
<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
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
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
  },
  props: {
    my_modal: Object
  },
  data() {
    return {
      ses_term_loading: false,
      saveHolidayLoading:false,
      form: {
        session_id: "",
        term_id: "",
      },
      searchInputs: null,
      sessions: {},
      terms: {},
      error_mssg:{}
    };
  },
  methods: {
    addSearchResult(searchInputs) {
      this.searchInputs.push({});
    },
    removeSearchResult(i) {
      this.searchInputs.splice(i, 1);
    },
    saveHoliday() {
      this.saveHolidayLoading = true;

      let form_data = new FormData();
      let url =this.route('core.structure.calendar.session.term.holiday.create');
      form_data.append("holiday", JSON.stringify(this.searchInputs));

      axios
        .post(url, form_data)
        .then((res) => {
          toastr.success(res.data.message);

          this.searchInputs = [{ holiday_desc: "", holiday_date: "" }];
          this.$emit('saved');
          this.closeMe()
        })
        .catch((err) => {
          this.error_mssg = err.response.data.error_msg;
        })
        .finally(() => {
          this.saveHolidayLoading = false;
        });
    },
    closeMe() {
      this.my_modal.hide("create-holiday");
    },
    
  },
  mounted() {
    this.searchInputs = [{ holiday_desc: "", holiday_date: "" }];
  },
};
</script>
<style scoped>
</style>