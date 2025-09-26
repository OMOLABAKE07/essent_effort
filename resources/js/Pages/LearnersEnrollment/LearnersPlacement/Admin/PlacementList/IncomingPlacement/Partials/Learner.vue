<template>
  <div class="main-card card">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <div class="card-body">
      <div class="row">
        <div class="col-md-3 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Gender Filter.</span>
            </div>
            <select class="form-control custom-select" v-model="filters.sex">
              <option value="">-- choose gender --</option>
              <option value="male">male</option>
              <option value="female">Female</option>
            </select>
          </div>
        </div>
        <div class="col-md-4 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Names/LIN Filter.</span>
            </div>
            <input type="text" class="form-control" v-model="filters.search" />
            <div class="input-group-append">
              <button
                type="button"
                class="btn btn-primary btn-sm"
                @click="getAllOutwardPlacedLearner(filters)"
              >
                Search
              </button>
            </div>
          </div>
        </div>
        <div class="col-md-12">
          <div class="table-responsive-sm">
            <table class="table table-bordered table-striped table-hover m-2">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Learner Details</th>
                  <th>Placed From</th>
                  <th>Placement Type</th>
                  <th
                    v-if="
                      $page.props.auth.user.user_type_id == 1 &&
                      $page.props.auth.user.ministry_staff.staff_type != 'zonal'
                    "
                  >
                    Action
                  </th>
                  <th v-else></th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(learner, index) in learners.data" :key="index">
                  <td>{{ index + 1 }}</td>
                  <td>
                    <div class="widget-content p-0">
                      <div class="widget-content-wrapper">
                        <div class="widget-content-left mr-3">
                          <img
                            width="42"
                            height="50"
                            :src="learner.user.image"
                            alt=""
                            class="rounded"
                          />
                        </div>
                        <div class="widget-content-left">
                          <div class="widget-heading">
                            {{
                              learner.user.lname +
                              " " +
                              learner.user.fname +
                              " " +
                              learner.user.mname
                            }}
                          </div>
                          <div class="widget-subheading">
                            {{ learner.user.sex }}<br />
                            {{ learner.user.dob }}
                          </div>
                        </div>
                        <div class="widget-content-right">
                          <div class="badge badge-danger">
                            {{ learner.user.userid }}
                          </div>
                        </div>
                      </div>
                    </div>
                  </td>
                  <td>
                    <div class="widget-content p-0">
                      <div class="widget-content-wrapper">
                        <div class="widget-content-left mr-3">
                          <img
                            width="42"
                            height="50"
                            :src="learner.previous_school.school_logo"
                            alt=""
                            class="rounded"
                          />
                        </div>
                        <div class="widget-content-left">
                          <div class="widget-heading">
                            {{ learner.previous_school.school_name }}
                            {{ learner.previous_school.lga.lganame }}
                          </div>
                          <div class="widget-subheading">
                            {{ learner.previous_school.school_category }} ({{
                              learner.previous_school.school_category
                            }})
                          </div>
                        </div>
                        <div class="widget-content-right">
                          <div class="badge badge-danger">
                            {{ learner.previous_school.school_code }}
                          </div>
                          <div
                            class="widget-content-left"
                            v-if="
                              learner.previous_school.longitude &&
                              learner.previous_school.latitude
                            "
                          >
                            <inertia-link
                              :href="
                                '/location/' + learner.previous_school.schid
                              "
                            >
                              <span
                                class="fa fa-map-marker fa-2x"
                                title="View Location Google Map"
                              ></span>
                            </inertia-link>
                          </div>
                        </div>
                      </div>
                    </div>
                    <p
                      class="text-danger"
                      v-if="
                        learner.previous_school.id == learner.school_placed.id
                      "
                    >
                      <em>This Learner applied from outsite the state</em>
                    </p>
                  </td>
                  <td>
                    <div class="alert alert-info">
                      {{
                        learner.admission
                          ? "This learner was placed through " +
                            learner.admission.session.session_name +
                            " " +
                            learner.admission.apptype.apptype_name +
                            "(" +
                            learner.admission.admission_name +
                            ")"
                          : "-"
                      }} {{  }}
                    </div>
                  </td>
                  <td>
                    <div
                      class="btn-actions-pane-right actions-icon-btn"
                      v-if="
                        $page.props.auth.user.user_type_id == 1 &&
                        $page.props.auth.user.ministry_staff.staff_type !=
                          'zonal'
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
                            @click="
                              withdrawStudent(learner);
                              $bvModal.show('placed-learner');
                            "
                          >
                            <i class="dropdown-icon lnr-inbox"></i>
                            <span>Withdraw Student </span>
                          </button>
                        </div>
                      </b-dropdown>
                    </div>
                    <div v-else></div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <div class="card-footer">
      <pagination
        :links="learners.links"
        v-on:fetchDataFrom="getNextPage($event)"
      ></pagination>
    </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import Pagination from "@/Layout/Components/Pagination";

export default {
  components: {
    VueElementLoading,
    Pagination,
  },
  props: {
    my_modal: Object,
    selected_data: {},
  },
  data() {
    return {
      loading: false,
      learners: {},
      filters: {
        school_placed: this.selected_data.id,
        session_id: this.selected_data.session_id,
      },
    };
  },

  methods: {
    closeMe() {
      this.my_modal.hide("placed-learner");
    },
    getAllOutwardPlacedLearner(filters = null, url = false) {
      this.loading = true;
      this.loading_text = "Fetching all learner placed from this school";
      let uri = url
        ? url
        : this.route(
            "learners_enrollment.learner_placement.admin.placement_list.inward_placement_learners"
          );
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.learners = res.data.data;
        })
        .catch((err) => {
          console.log(err);
        })
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
    getNextPage(k) {
      this.getAllOutwardPlacedLearner(this.filters, k);
    },
    withdrawStudent(data) {
      this.loading = true;
      this.loading_text = "Fetching all learner placed from this school";
      let uri = this.route(
        "learners_enrollment.learner_placement.admin.placement_list.withdraw_student"
      );
      axios
        .post(uri, data)
        .then((res) => {
          // this.learners = res.data.data;
          toastr.success("Operaton Successful");
        })
        .catch((err) => {
          console.log(err);
        })
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
  },

  mounted() {
    this.getAllOutwardPlacedLearner(this.filters);
  },
};
</script>

<style>
</style>
