<template>
  <div>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
                Certification Application Breakdown
              </div>
            </div>
            <div class="card-body">
              <div class="">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div class="row">
                  <div
                    class="col-md-8 mb-2"
                    v-if="filters.view_status == 'organization'"
                  >
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Lga</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filters.lga"
                        @change="getPaginateOrganizationCertificate()"
                      >
                        <option value="">--select--</option>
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
                  <div
                    class="col-md-4 mb-2"
                    v-if="filters.view_status == 'individual'"
                  >
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Skill Area</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filters.skill_area_id"
                        @change="
                          getSkillAreaQualification(filters.skill_area_id);
                          getPaginateIndividualCertificate();
                        "
                      >
                        <option value="">--select--</option>
                        <option
                          :value="sk.id"
                          v-for="(sk, i) in skill_area"
                          :key="i"
                        >
                          {{ sk?.sector_name }}
                        </option>
                      </select>
                    </div>
                  </div>
                  <div
                    class="col-md-4 mb-2"
                    v-if="filters.view_status == 'individual'"
                  >
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Qualification</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filters.qualification_id"
                        @change="getPaginateIndividualCertificate()"
                      >
                        <option value="">--select--</option>
                        <option
                          :value="qlf.id"
                          v-for="(qlf, i) in qualifications"
                          :key="i"
                        >
                          {{ qlf?.qualification_name }}
                        </option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-4 mb-2">
                    <div class="mb-3 d-flex align-items-center d-flex p-3">
                      <div class="form-check">
                        <input
                          class="form-check-input"
                          type="radio"
                          name="view_status"
                          id="organization"
                          value="organization"
                          @change="switchView"
                          v-model="filters.view_status"
                        />
                        <label class="form-check-label" for="organization"
                          ><strong>Organization</strong></label
                        >
                      </div>
                      <div class="form-check">
                        <input
                          class="form-check-input"
                          type="radio"
                          name="view_status"
                          id="individual"
                          value="individual"
                          @change="switchView"
                          v-model="filters.view_status"
                        />
                        <label class="form-check-label" for="individual"
                          ><strong>Individual</strong></label
                        >
                      </div>
                    </div>
                    <!-- <div class="ml-auto float-right">
                      <toggle-button
                        :labels="{
                          checked: 'Individual',
                          unchecked: 'Organization',
                        }"
                        @change="switchView"
                        :color="{ checked: '#7DCE94', unchecked: '#82C7EB' }"
                        :width="100"
                      />
                    </div> -->
                  </div>
                </div>
                <div class="table-responsive-sm">
                  <table
                    class="table table-sm table-striped table-bordered table-hover"
                    v-if="filters.view_status == 'organization'"
                  >
                    <thead>
                      <tr>
                        <th width="5%">#</th>
                        <th width="50%">Organization</th>
                        <th width="15%">Application</th>
                        <th width="15%">Lga</th>
                        <th width="10%">Status</th>
                        <th width="5%">Action</th>
                      </tr>
                    </thead>
                    <tbody v-if="trainCenter?.data?.length > 0">
                      <tr
                        v-for="(center, index) in trainCenter.data"
                        :key="index"
                      >
                        <td>{{ index + 1 }}</td>
                        <td>{{ center.org_name }}</td>
                        <td>
                          <span
                            class="text-primary"
                            style="cursor: pointer"
                            @click="
                              getBatchList(center?.organization_id);
                              $bvModal.show('get_batch_list');
                            "
                          >
                            {{ center.total_applications }}
                          </span>
                        </td>
                        <td>{{ center.lganame }}</td>
                        <td>
                          <span class="badge badge-warning badge-pill">
                            {{ center.batch_status }}
                          </span>
                        </td>
                        <td>
                          <button
                            class="btn btn-alternate btn-sm"
                            @click="
                              getBatchList(center?.organization_id);
                              $bvModal.show('get_batch_list');
                            "
                          >
                            Treat
                          </button>
                        </td>
                      </tr>
                    </tbody>
                    <tbody v-else>
                      <tr>
                        <td colspan="6">
                          <div class="alert alert-info text-center">
                            <h5>No Record Found</h5>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div class="table-responsive-sm">
                  <table
                    class="table table-sm table-striped table-bordered table-hover"
                    v-if="filters.view_status == 'individual'"
                  >
                    <thead>
                      <tr>
                        <th width="5%">#</th>
                        <th width="15%">Full Name</th>
                        <th width="15%">Organization</th>
                        <th width="10%">Batch No</th>
                        <th width="15%">Skill Area</th>
                        <th width="15%">Qualification</th>
                        <th width="15%">Date Applied</th>
                        <th width="5%">Status</th>
                        <!-- <th width="5%">Action</th> -->
                      </tr>
                    </thead>
                    <tbody v-if="trainCenter2?.data?.length > 0">
                      <tr
                        v-for="(center, index) in trainCenter2.data"
                        :key="index"
                      >
                        <td>{{ index + 1 }}</td>
                        <td>
                          {{
                            center.lname +
                            " " +
                            center.fname +
                            " " +
                            center.mname
                          }}
                        </td>
                        <td>
                          {{ center.org_name }}
                        </td>
                        <td>
                          <span class="badge badge-success badge-pill">
                            {{ center.batch_no }}
                          </span>
                        </td>
                        <td>
                          {{ center.sector_name }}
                        </td>
                        <td>
                          {{ center.qualification_name }}
                        </td>
                        <td>
                          {{ center?.date_applied | moment("D/M/YYYY") }}
                        </td>
                        <td>
                          <span class="badge badge-warning badge-pill">
                            {{ center.batch_status }}
                          </span>
                        </td>
                        <!-- <td>
                          <button
                            class="btn btn-alternate btn-sm"
                            @click="
                              getBatchList(center?.organization_id);
                              $bvModal.show('get_batch_list');
                            "
                          >
                            Treat
                          </button>
                        </td> -->
                      </tr>
                    </tbody>
                    <tbody v-else>
                      <tr>
                        <td colspan="8">
                          <div class="alert alert-info text-center">
                            <h5>No Record Found</h5>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            <div class="card-footer">
              <pagination
                :links="trainCenter.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <b-modal
      id="get_batch_list"
      title="View Pending Batch Breakdown"
      hide-footer
      size="xl"
    >
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="table-responsive">
        <table class="table table-striped table-bordered">
          <thead>
            <tr>
              <th>S/N</th>
              <th>Batch No</th>
              <th>Total</th>
              <th>Student List</th>
            </tr>
          </thead>
          <tbody v-if="batch_list.length > 0">
            <tr v-for="(bl, i) in batch_list" :key="i">
              <td>{{ i + 1 }}</td>
              <td>
                <span class="badge badge-success">
                  {{ bl.batch_no }}
                </span>
              </td>
              <td>
                <span class="badge badge-info">
                  {{ bl.total_in_batch }}
                </span>
              </td>
              <td>
                <div class="ml-auto float-right mb-2 mt-1">
                  <button
                    type="button"
                    class="btn btn-primary btn-sm"
                    @click="
                      treatAll(bl.batch_no, 'approved', bl.organization_id)
                    "
                  >
                    Approve All
                  </button>
                  <button
                    type="button"
                    class="btn btn-danger btn-sm"
                    @click="
                      treatAll(bl.batch_no, 'declined', bl.organization_id)
                    "
                  >
                    Decline All
                  </button>
                </div>

                <table class="table table-striped table-bordered">
                  <thead class="thead">
                    <tr>
                      <td>Full Name</td>
                      <td>OGSQ Number</td>
                      <td>Skill Area</td>
                      <td>Skill Quali.</td>
                      <td>Gender</td>
                      <td>DOB</td>
                      <td>Action</td>
                    </tr>
                  </thead>
                  <tbody class="tbody">
                    <tr v-for="(std, idx) in bl.students" :key="idx">
                      <td>{{ std.full_name }}</td>
                      <td>
                        <span class="badge badge-alternate">
                          {{ std.ogsq_number }}
                        </span>
                      </td>
                      <td>{{ std.sector_name }}</td>
                      <td>{{ std.qualification }}</td>
                      <td>{{ std.gender }}</td>
                      <td>{{ std.dob }}</td>
                      <td>
                        <button
                          class="btn btn-alternate btn-sm"
                          @click="
                            setCurrent(std);
                            $bvModal.show('treat');
                          "
                        >
                          Treat
                        </button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </td>
            </tr>
          </tbody>
          <tbody v-else>
            <tr>
              <td colspan="4">
                <div class="alert alert-info text-center">
                  <h5>No Record Found</h5>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Close
        </button>
      </div>
    </b-modal>
    <b-modal
      id="treat"
      title="Treat Student Certificate Request"
      hide-footer
      size="md"
    >
      <Treat :current="current" :my_modal="this.$bvModal" />
    </b-modal>
  </div>
</template>
        <script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";
import toastr from "toastr";
import Treat from "./Partials/Treat";

import VueElementLoading from "vue-element-loading";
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
import { ToggleButton } from "vue-js-toggle-button";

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
    PageTitle,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    ToggleButton,
    Treat,
  },
  data() {
    return {
      heading: "Skills Qualification",
      subheading: "Skills Qualification Overview",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      current_users: null,
      trainCenter: { data: [] },
      trainCenter2: { data: [] },
      current: {},
      loading: false,
      trainCenterAnalytic: {},
      currentPg: false,
      filters: {
        status: "pending",
        view_status: "organization",
      },
      batch_list: [],
      lgas: {},
      skill_area: {},
      qualifications: [],
    };
  },
  created() {
    eventBus.$on("reload", () => {
      this.getPaginateIndividualCertificate();
      this.getPaginateOrganizationCertificate();
      this.getBatchList(this.current.organization_id);
    });
  },
  methods: {
    treatAll(batch, status, organization_id) {
      this.$swal({
        icon: "info",
        title: `You Are About To  ${
          status == "approved" ? "Approve" : "Decline"
        } This Batch Application`,
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          let data = {
            batch: batch,
            organization_id: organization_id,
            status: status,
          };

          this.loading = true;
          axios
            .post("/ogsq/training_center/admin/certificate/treat_all", {
              data: data,
            })
            .then((res) => {
              this.loading = false;
              toastr.success("Application Treated successfully.");
              eventBus.$emit("reload");
              this.getBatchList(organization_id);
              //   this.closeMe();
            })
            .catch((err) => {
              this.loading = false;
              this.errors = err.response?.data?.errors || {};
            })
            .finally(() => {});
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    closeMe() {
      this.$bvModal.hide("get_batch_list");
    },
    getBatchList(organization_id) {
      this.loading = true;

      axios
        .post(
          "/ogsq/training_center/admin/certificate/fetch_certificate_by_batch",
          {
            organization_id: organization_id,
            filters: this.filters,
          }
        )
        .then((res) => {
          this.loading = false;

          this.batch_list = res.data.data;
        })
        .catch((err) => {
          this.loading = false;
          this.errors = err.response?.data?.errors || {};
        })
        .finally(() => {});
    },
    getPaginateOrganizationCertificate(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : this.route(
            "ogsq.training_center.admin.certificate.fetch_certificate_by_org"
          );
      axios
        .post(uri, { filters: this.filters })
        .then((res) => {
          this.trainCenter = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getPaginateIndividualCertificate(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : this.route(
            "ogsq.training_center.admin.certificate.fetch_certificate_in_all_org_together"
          );
      axios
        .post(uri, { filters: this.filters })
        .then((res) => {
          // return console.log(res.data, 664);

          this.trainCenter2 = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getAllLga() {
      axios
        .get("/api/state/lgas2")
        .then((res) => {
          this.lgas = res.data;
        })
        .catch((err) => {})
        .finally(() => {});
    },

    setCurrent(data) {
      this.current = data;
    },
    getNextPage(k) {
      if (this.filters.view_status == true) {
        this.getPaginateOrganizationCertificate(this.filters);
      } else {
        this.getPaginateIndividualCertificate(this.filters);
      }
      this.currentPg = k;
    },
    switchView() {
      if (this.filters.view_status == "organization") {
        this.filters.view_status = "organization";
        this.getPaginateOrganizationCertificate(this.filters);
      } else {
        this.filters.view_status = "individual";
        this.fetchSkillArea();
        this.getPaginateIndividualCertificate(this.filters);
      }
    },
    getSkillAreaQualification(skill_area_id) {
      axios
        .get("/ogsq/skill_area_qualification/" + skill_area_id)
        .then((res) => {
          this.qualifications = res?.data?.data;
        })
        .catch((err) => {})
        .finally(() => {});
    },
    fetchSkillArea() {
      axios
        .get("/ogsq/fetch_skill_area_web")
        .then((res) => {
          this.skill_area = res?.data?.data;
        })
        .catch((err) => {})
        .finally(() => {});
    },
  },
  computed: {},
  mounted() {
    this.getPaginateOrganizationCertificate(this.filters);
    this.getAllLga();
  },
  layout: (h, page) => h(Main, [page]),
};
</script>
            
  <style></style>
            