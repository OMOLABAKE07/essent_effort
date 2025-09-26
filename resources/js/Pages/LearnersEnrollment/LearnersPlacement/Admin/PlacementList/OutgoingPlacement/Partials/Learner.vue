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
                  <th>Placed To</th>
                  <th>Placement Type</th>
                  <th></th>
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
                            :src="learner.school_placed.school_logo"
                            alt=""
                            class="rounded"
                          />
                        </div>
                        <div class="widget-content-left">
                          <div class="widget-heading">
                            {{ learner.school_placed.school_name }}
                            {{ learner.school_placed.lga.lganame }}
                          </div>
                          <div class="widget-subheading">
                            {{ learner.school_placed.school_category }} ({{
                              learner.school_placed.school_category
                            }})
                          </div>
                        </div>
                        <div class="widget-content-right">
                          <div class="badge badge-danger">
                            {{ learner.school_placed.school_code }}
                          </div>
                          <div
                            class="widget-content-left"
                            v-if="
                              learner.school_placed.longitude &&
                              learner.school_placed.latitude
                            "
                          >
                            <inertia-link
                              :href="'/location/' + learner.school_placed.schid"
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
                      }} {{ formatDate(learner.created_at) }}

                    </div>
                  </td>
                  <td></td>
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
        prev_school_id: this.selected_data.id,
        session_id: this.selected_data.session_id,
      },
      loading_text: "",
    };
  },

  methods: {
    closeMe() {
      this.my_modal.hide("placed-learner");
    },
    formatDate(value) {
      if (!value) return ''
      return new Date(value).toLocaleString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
        hour12: true
      })
    },
    getAllOutwardPlacedLearner(filters = null, url = false) {
      this.loading = true;
      this.loading_text = "Fetching all learner placed from this school";
      let uri = url
        ? url
        : this.route(
            "learners_enrollment.learner_placement.admin.placement_list.outward_placement_learners"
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
  },

  mounted() {
    console.log(this.selected_data);
    this.getAllOutwardPlacedLearner(this.filters);
  },
};
</script>

<style>
</style>
