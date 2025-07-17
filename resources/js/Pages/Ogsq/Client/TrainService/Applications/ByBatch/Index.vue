<template>
  <div>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
                Certification Application Breakdown
              </div>
            </div>
            <div class="card-body">
              <div class="">
                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                <!-- v-if="trainCenter.data.length" -->
                <div class="table-responsive-sm">
                  <table class="table table-sm table-striped table-bordered table-hover">
                    <thead>
                      <tr>
                        <th width="5%">#</th>
                        <th width="45%">Batch No</th>
                        <th width="15%">Applied</th>
                        <th width="15%">Approved</th>
                        <th width="15%">Outstanding</th>
                        <th width="15%">Date Created</th>
                        <!-- <th width="5%">Action</th> -->
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(center, index) in trainCenter.data" :key="index">
                        <td>{{ index + 1 }}</td>
                        <td>
                          {{ center?.batch_no }}
                        </td>
                        <td>
                          <span style="cursor: pointer" class="text-primary" @click="
                            getBatchList(center?.batch_no, 'all');
                          $bvModal.show('get_batch_list');
                          ">
                            {{ center?.applied }}
                          </span>
                        </td>
                        <td>
                          <span @click="
                            getBatchList(center?.batch_no, 'approved');
                          $bvModal.show('get_batch_list');
                          " style="cursor: pointer" class="text-primary">
                            {{ center?.approved }}
                          </span>
                        </td>
                        <td style="cursor: pointer" class="text-primary">
                          <span @click="
                            getBatchList(center?.batch_no, 'pending');
                          $bvModal.show('get_batch_list');
                          " style="cursor: pointer">
                            {{ center?.outstanding }}
                          </span>
                        </td>
                        <td>
                          {{ center?.created_at | moment("D/M/YYYY") }}
                        </td>

                        <!-- <td>
                          <div class="btn-actions-pane-right actions-icon-btn">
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
                                  @click="
                                    setCurrent(center);
                                    $bvModal.show('edit-train-center');
                                  "
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Edit/View.</span>
                                </button>
                              </div>
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="withDraw(center)"
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Witrhdraw Application.</span>
                                </button>
                              </div>
                            </b-dropdown>
                          </div>
                        </td> -->
                      </tr>
                    </tbody>
                  </table>
                </div>
                <!-- <div class="alert alert-info shadow-sm" v-else>
                  <h4>No records found</h4>
                </div> -->
              </div>
            </div>
            <div class="card-footer">
              <pagination :links="trainCenter.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <b-modal id="get_batch_list" :title="`Batch List for ${batch_list[0]?.batch_no}`" hide-footer size="lg">
      <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
      <div>
        <button class="btn btn-primary btn-sm float-right" type="button" @click="generateNumber(batch_list)">Generate
          Student
          Number</button>
      </div>
      <div class="table-responsive">
        <table class="table table-striped table-bordered mt-2">
          <thead>
            <tr>
              <th>S/N</th>
              <th>Fullname</th>
              <th>Student Number</th>
              <!-- <th>Ogsq Cert No</th> -->
              <th>Email</th>
              <th>Gender</th>
              <th>D.O.B</th>
              <!-- <th>Action</th> -->
            </tr>
          </thead>
          <tbody>
            <tr v-for="(bl, i) in batch_list" :key="i">
              <td>{{ i + 1 }}</td>
              <td>

                {{
                  bl?.user?.fname +
                  " " +
                  bl?.user?.lname +
                  " " +
                  bl?.user?.lname
                }}

              </td>
              <td>
                <span class="badge badge-danger float-right" v-if="bl?.student_number != null">
                  {{ bl?.student_number }}
                </span>
                <span v-else class="badge badge-info">
                  Not Generated
                </span>
              </td>
              <!-- <td>{{ bl?.cert_reg_no }}</td> -->
              <td>{{ bl?.user?.email }}</td>
              <td>{{ bl?.user?.sex }}</td>
              <td>{{ bl?.user?.dob }}</td>
              <!-- <td v-if="bl?.student_number == null">
                <button class="btn btn-primary btn-sm">Generate Student Number</button>
              </td> -->
            </tr>
          </tbody>
        </table>
      </div>
    </b-modal>
    <!-- <b-modal
      id="edit-train-center"
      size="xl"
      hide-footer
      title="Edit/View Training Center Information"
    >
      <Edit
        :my_modal="this.$bvModal"
        :current="current"
        @dcreate="getPaginateTrainCenter()"
      />
    </b-modal>
    <b-modal
      id="process-train-center"
      size="md"
      hide-footer
      title="Process Training Center Information"
    >
      <ProcessApplication
        :my_modal="this.$bvModal"
        :current="current"
        @dcreate="getPaginateTrainCenter()"
      />
    </b-modal> -->
  </div>
</template>
<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";

import toastr from "toastr";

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
  },
  data() {
    return {
      heading: "Skills Qualification",
      subheading: "Skills Qualification Overview",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      current_users: null,
      trainCenter: { data: [] },
      current: {},
      loading: false,
      trainCenterAnalytic: {},
      currentPg: false,
      filters: {
        status: "approve",
      },
      batch_list: [],
      refreshKey: 0
    };
  },
  methods: {
    async generateNumber(batch_list) {
      const result = await this.$swal({
        icon: "info",
        title: "Are you sure you want to generate student numbers?",
        showCancelButton: true,
        confirmButtonText: "Yes, Continue!",
        cancelButtonText: "No, Cancel",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      });

      if (result.value) {
        this.loading = true;
        axios
          .post("/ogsq/training_center/client/generate_number", {
            batch_list: batch_list,
          })
          .then(async (res) => {
            toastr.success(res.data.message);

            // Get the batch_no
            const batchNo = batch_list[0]?.batch_no;
            console.log(batchNo, 9988);

            if (batchNo) {
              // Await the fresh fetch to ensure Vue sees updated array
              await this.getBatchList(batchNo, "all");
            }

            // Optionally update main list
            this.getPaginateTrainCenter();
          })
          .catch((err) => {
            this.errors = err.response?.data?.errors || {};
          })
          .finally(() => {
            this.loading = false;
          });
      } else {
        this.$swal("Cancelled", "Operation Cancelled", "info");
      }
    }

    ,
    withDraw(d) {
      this.$swal({
        icon: "info",
        title: "You Are About To Withdraw This Application",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Withdraw!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          let data = {
            process_status: "withdrawn",
            id: d.id,
          };
          this.loading = true;
          axios
            .put("/ogsq/training_center/process-application/" + data.id, data)
            .then((res) => {
              this.loading = false;
              toastr.success("Application Withdrawn successfully.");
              eventBus.$emit("reload");

              this.getPaginateTrainCenter(this.filters);
            })
            .catch((err) => {
              this.loading = false;
              this.errors = err.response?.data?.errors || {};
            })
            .finally(() => { });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    getPaginateTrainCenter(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : this.route(
          "ogsq.training_center.client.fetch_student_cert_request_by_batch"
        );
      axios
        .post(uri, { filters: this.filters })
        .then((res) => {
          this.$set(this, 'trainCenter', res.data.data || { data: [] });
          this.getAnalytics();
        })
        .catch((err) => { })
        .finally(() => {
          this.loading = false;
        });
    },
    getBatchList(batch_no, type) {
      this.loading = true;

      axios
        .get(
          "/ogsq/training_center/client/get_batch_list/" + batch_no + "/" + type
        )
        .then((res) => {
          this.loading = false;
          // this.batch_list = res.data.data;
          this.$set(this, 'batch_list', res.data.data || []);
          // console.log(res.data, 34343);
        })
        .catch((err) => {
          this.loading = false;
          this.errors = err.response?.data?.errors || {};
        })
        .finally(() => { });
    },
    setCurrent(data) {
      this.$set(this, 'current', data);
    },
    getAnalytics(filters = null) {
      axios
        .post(this.route("ogsq.skill_area.skill_analytic"), {
          filters: filters,
        })
        .then((res) => {
          this.$set(this, 'trainCenterAnalytic', res.data.data || {});
        })
        .catch((err) => { })
        .finally(() => {
          this.loading = false;
          this.analytics_loading = false;
        });
    },
    getNextPage(k) {
      this.getPaginateTrainCenter(this.filters, k);
      this.currentPg = k;
    },
  },
  computed: {},
  mounted() {
    this.getPaginateTrainCenter(this.filters);
  },
  layout: (h, page) => h(Main, [page]),
};
</script>

<style></style>