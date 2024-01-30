<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
    </transition>

    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <!-- <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
               Manage  Phet Simulation Links
              </div> -->
              <div
                class="btn-actions-pane-right text-capitalize actions-icon-btn"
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
                      @click="$bvModal.show('create-phet-link')"
                    >
                      <i
                        class="pe-7s-note icon-gradient bg-grow-early mr-2"
                      ></i>
                      <span>Add Link</span>
                    </button>
                  </div>
                </b-dropdown>
              </div>
            </div>
            <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-4 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Search Filter</span>
                    </div>
                    <input type="text" @keyup.enter="searchData" v-model="search" class="form-control" placeholder="Name of Sub topic"/>
                  </div>
                </div>
              </div>
              <div class="">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div class="table-responsive-sm" v-if="phetSimulationLinks.data.length">
                  <table
                    class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
                  >
                    <thead>
                      <tr>
                        <th width="10%">#</th>
                        <th width="10%">Title</th>
                        <th width="10%">Topic</th>
                        <th width="25%">Subject</th>
                        <th width="15%">Link</th>
                        <th width="15%">Status</th>
                        <th width="5%">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(s,i) in phetSimulationLinks.data" :key="i">
                        <td>{{i + 1}}</td>
                        <td>{{s.sub_topic}}</td>
                        <td>{{s.topic}}</td>
                        <td>{{s.subject_name}}</td>
                        <td>{{s.link}}</td>
                        <td>
                          <span
                            class="badge"
                            :class="{
                              'badge-success' : s.status == 'active',
                              'badge-danger' : s.status == 'inactive',
                            }"
                          >
                          {{s.status}}
                          </span>
                        </td>
                        <td>
                          <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                            <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                              <span slot="button-content">
                                <font-awesome-icon icon="th" />
                              </span>
                              <div> 
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="$bvModal.show('edit-phet-link'); setCurrent(s)"
                                >
                                  <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                  <span>Edit </span>
                                </button>
                              </div>
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="deletePhetSimulationLink(s)"
                                >
                                  <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                  <span>Delete</span>
                                </button>
                              </div>
                            </b-dropdown>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div class="alert alert-info shadow-sm" v-else>
                  <h4>No records found</h4>
                </div>
              </div>
            </div>
            <div class="text-right card-footer">
              <pagination :links="phetSimulationLinks.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <!-- Create Single Entry Modal  -->
    <b-modal id="create-phet-link" hide-footer title="Add New Simulation Link">
      <create-phet-link @link-created="getAllphetSimulationLinks" :my_modal="$bvModal" :phetTopics="phetTopics" />
    </b-modal>
    <b-modal id="edit-phet-link" hide-footer title="Edit Simulation Link">
      <edit-link-topic @link-edited="getAllphetSimulationLinks" :data="currentTopic" :my_modal="$bvModal" :phetTopics="phetTopics" />
    </b-modal>
   
  </div>
</template>

<script>
import toastr from "toastr";
import Pagination from "@/Layout/Components/Pagination";
import CreatePheSimulationLink from "./Partials/create-phet-link";
import EditPhetSimulation from "./Partials/edit-phet-link";
import Main from '@/Layout/Wrappers/baseLayout'
import PageTitle from '@/Layout/Components/PageTitle'
import { library } from '@fortawesome/fontawesome-svg-core'
import VueElementLoading from "vue-element-loading";

import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
} from '@fortawesome/free-solid-svg-icons'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode,
)


export default {
  components: {
    Pagination,VueElementLoading,
    'font-awesome-icon': FontAwesomeIcon,
    "create-phet-link": CreatePheSimulationLink,
    "edit-link-topic": EditPhetSimulation,PageTitle
  },
  computed: {},
  mounted() {
    this.getphetTopicss()
    this.getAllphetSimulationLinks()
  },
  data() {
    return {
      heading:"Phet Simulation links",
      icon: 'pe-7s-share icon-gradient bg-tempting-azure',
      subheading:"",
      loading: false,
      picLoading: false,
      search: "",
      states: {},
      filter: {},
      phetSimulationLinks: { data: [] },
      currentTopic: {},
      componentKey: 0,
      duplicates: {},
      phetTopics: [],
      currentPg:false,
    };
  },
  methods: {
    searchData() {
      this.filter.search = this.search;
      this.getAllphetSimulationLinks(this.filter);
    },
    getAllphetSimulationLinks(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.route("phet.admin.manage_simulation_link.all");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.phetSimulationLinks = res.data;
          this.loading = false;

        })
        .catch((err) => {
          this.loading = false;
          swal("Error", this.getMessage("fetchError", ["Topic"]), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    // method to get the next page of items
    getNextPage(k) {
      this.getAllphetSimulationLinks(this.filter, k);
      this.currentPg = k
    },
    closeMe(param) {
      this.$bvModal.hide(param);
    },
    getphetTopicss()
    {
      axios
        .post(this.route("phet.admin.manage_subjects_topics.topics.all"),{activeStatus:true})
        .then((res) => {
          this.phetTopics = res.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("fetchError", ["Topics"]), "error");
        })
        .finally(() => {
        });
    },

    setCurrent(d) {
      this.currentTopic=d;
    },
    deletePhetSimulationLink(rec) {
      this.loading=true;
      this.$swal({
        icon: "warning",
        title: "Delete Phet link",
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
          axios.post(this.route("phet.admin.manage_simulation_link.delete"), {id:rec.id})
            .then(({ data }) => {
                this.loading = false;
               
                this.getAllphetSimulationLinks();
            })
            .catch((err) => {
                this.loading = false;
                this.$swal("Error", "Operation Failed", "error");
            });
          } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
            this.loading = false;
          }
      });
    }
  },
  layout: (h, page) => h(Main, [page]),
}
</script>

<style></style>
