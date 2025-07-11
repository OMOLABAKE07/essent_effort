<template>
  <div>
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <div class="card">
      <div class="card-header-tab card-header">
        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
          <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
          Centre Manager
        </div>
        <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
          <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
            <span slot="button-content">
              <font-awesome-icon icon="th" />
            </span>
            <div>
              <button type="button" tabindex="0" class="dropdown-item" @click="$bvModal.show('create-centre')">
                <i class="pe-7s-note icon-gradient bg-grow-early mr-2"></i>
                <span>Create Centre</span>
              </button>
            </div>
          </b-dropdown>
        </div>
      </div>
      <div class="card-body">
        <div class="row my-3">
          <!-- <div class="col-md-4">
						<div class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text">Lgas</span>
							</div>
							<select name="lgas" v-model="filters.lga" @change="allCentres(filters)" id=""
								class="form-control custom-select">
								<option value="">--select--</option>
								<option v-for="(lg, i) in lgas" :key="i" :value="lg.id">
									{{ lg.lganame }}
								</option>
							</select>
						</div>
					</div> -->
          <div class="col-md-4">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Batch</span>
              </div>
              <select name="lgas" v-model="filters.batchStatus" @change="allCentres(filters), getAnalytics(filters)"
                id="" class="form-control custom-select">
                <option value="">--select--</option>
                <option v-for="(bat, i) in batchStatus && batchStatus" :key="i" :value="bat.id">
                  {{ bat && bat.name }}
                </option>
              </select>
            </div>
          </div>
          <div class="col-md-4">
            <div class="input-group">
              <input type="text" v-model="filters.search" class="form-control" id="" placeholder="Search by Name" />
              <div class="input-group-append">
                <button class="btn btn-primary" @click="allCentres(filters)">
                  search
                </button>
              </div>
            </div>
          </div>
        </div>
        <div class="table-responsive">
          <table class="table table-bordered table-sm">
            <thead>
              <tr>
                <th width="5%">S/N</th>
                <th width="20%">Centre Name</th>
                <!-- <th width="3%">Local Government</th> -->
                <th width="5%">Quota</th>
                <th width="6%">Quota Used</th>
                <th width="6%">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(c, i) in centre.data" :key="i">
                <td>{{ i + 1 }}</td>
                <td>{{ c.centre_name }}</td>
                <!-- <td>{{ c.lga.lganame }}</td> -->
                <td>{{ Number(c.quota).toLocaleString() }}</td>
                <td>{{ Number(c.quota_used).toLocaleString() }}</td>
                <td class="">
                  <div class="btn-actions-pane-right actions-icon-btn">
                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                      <span slot="button-content">
                        <font-awesome-icon icon="th" />
                      </span>
                      <div>
                        <button type="button" tabindex="0" class="dropdown-item" @click="
                            current = c;
                            $bvModal.show('edit-centre');
                          ">
                          <i class="dropdown-icon lnr-inbox"></i>
                          <span>Edit Centre</span>
                        </button>
                      </div>
                      <div>
                        <button type="button" tabindex="0" class="dropdown-item" @click="DeleteCentre(c.id)">
                          <i class="dropdown-icon lnr-inbox"></i>
                          <span>Delete Centre</span>
                        </button>
                      </div>
                      <div>
                        <button type="button" tabindex="0" class="dropdown-item" @click="downloadCsv(c.id)">
                          <i class="dropdown-icon lnr-inbox"></i>
                          <span>Download Attendance</span>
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
      <div class="card-footer">
        <div class="ml-auto">
          <pagination :links="centre.links" v-on:fetchDataFrom="getNextPage($event)">
          </pagination>
        </div>
      </div>
    </div>
    <b-modal id="create-centre" size="lg" hide-footer :title="`Create Centre`">
      <CreateCentre :my_modal="this.$bvModal" :current="current" @refresh="allCentres(filters)" />
    </b-modal>

    <b-modal id="edit-centre" size="lg" hide-footer :title="`Edit Centre`">
      <EditCentre :my_modal="this.$bvModal" :current="current" />
    </b-modal>
  </div>
</template>

<script>
import CreateCentre from "./CreateCentre.vue";
import EditCentre from "./EditCentre.vue";
import Enroll from "../EnrollTeacherToSchool.vue";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import Sparkline from "vue-sparklines";
import VueCircle from "vue2-circle-progress";
import VueElementLoading from "vue-element-loading";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
import toastr from "toastr";

import {
  faAngleDown,
  faArrowLeft,
  faArrowRight,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
library.add(faAngleDown, faArrowLeft, faArrowRight, faAngleUp, faTh);
export default {
  components: {
    PageTitle,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    VueCircle,
    Sparkline,
    Pagination,
    EditCentre,
    Enroll,
    CreateCentre,
  },
  data: () => ({
    heading: "OgunTEACh",
    subheading: "",
    icon: "pe-7s-graph icon-gradient bg-ripe-malin",
    loading: false,
    centre: {},
    current: {},
    sessions: {},
    filters: {},
    lgas: {},
    form: {},
    analytics: {},
    setUserId: "",
    schools: {},
    batchStatus:""
  }),
  methods: {
    getBatcheStatus() {
      this.loading = true;
      axios
        .get(this.route("ogun_teach.get-batch"))
        .then((res) => {
          this.batchStatus = res.data
        })
        .catch((err) => {
          toastr.error("Unable to fetch status, try again later");
        })
        .finally(() => (this.loading = false));
    },

    getLgas() {
      axios
        .get("/api/moest/lgas")
        .then((res) => {
          this.lgas = res.data;
        })
        .catch((err) => {})
        .finally(() => {});
    },
    getNextPage(k) {
      this.allApplicants(this.filters, k);
    },
    allCentres(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : route("ogun_teach.admin.centre.all_centre");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.centre = res.data.centres;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    DeleteCentre(id) {
      this.loading = true;
      this.$swal({
        icon: "info",
        title: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          axios
            .delete(
              this.route("ogun_teach.admin.centre.delete_centre", {
                centre_id: id,
              })
            )
            .then((res) => {
              toastr.success(res.data.message);
              this.allCentres();
            })
            .catch((err) => {
              toastr.error(err.response.data.message);
              this.allCentres();
            })
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.loading = false;
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    downloadCsv(id) {
      this.loading = true;

      axios({
        url: this.route("ogun_teach.admin.centre.download_teach_attendance", {
          centre_id: id,
        }),
        method: "get",
        responseType: "blob",
      }).then((response) => {
        var fileURL = window.URL.createObjectURL(new Blob([response.data]));
        var fileLink = document.createElement("a");

        fileLink.href = fileURL;
        fileLink.setAttribute("download", "ogun_attendance.xlsx");
        document.body.appendChild(fileLink);
        this.loading = false;

        fileLink.click();
      });
    },
  },
  mounted() {
    this.allCentres();
    this.getLgas();
    this.getBatcheStatus()

  },
  layout: (h, page) => h(Main, [page]),
};
</script>

<style scope>
table td {
  vertical-align: middle !important;
}

.analytics-circle {
  width: 78px;
  border-radius: 50%;
  background: gray;
  height: 76px;
}

/* .btn-primary {
      background: blue;
    } */

.fixed_height {
  height: 360px;
}

.card-big {
  background: rgba(0, 0, 255, 0.801);
}

@media screen and (max-width: 700px) {
  .fixed_height {
    height: auto;
  }

  .analytics-circle {
    margin: 0 auto;
  }
}
</style>
