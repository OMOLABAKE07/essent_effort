<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    
    <transition name="fade" mode="out-in">
        <div>
            <div class="card-hover-shadow-2x mb-3 card">
                    <!-- <div class="card-header-tab card-header">
                        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                        <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                        Phet Simulation 
                        </div>

                      
                    </div> -->

                    <div class="card-body">
                        <div class="row mb-3">
                        <div class="col-md-3 mb-2">
                            <div class="input-group">
                            <div class="input-group-prepend">
                            <span class="input-group-text">Subject</span>
                            </div>
                            <select class="form-control custom-select" @change="getAllSims(filter)" v-model="filter.phet_subject_id" name="class_name"   required>
                              <option  value="">-Choose-</option>
                              <option v-for="(s,i) in phetSubjects" :value="s.id" :key="i">{{s.subject_name}}</option>
                            </select>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                <span class="input-group-text">Search Filter</span>
                                </div>
                                <input type="text" v-model="filter.sub_topic" class="form-control" placeholder="Name of Simulation Title"/>
                            </div>
                        </div>
                        <div class="col-2">
                                <button class="btn btn-success" @click="getAllSims(filter)">Search</button>
                            </div>
                        </div>
                        <div class="scroll-area-lg">
                        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                        <div v-if="sims.data.length">
                            <div class="row">
                                <div v-for="(s, i) in sims.data" :key="i" class="col-md-3 mb-2">
                                    <div class="card shadow-sm" @click="setCurrent(s)">
                                        <iframe :src="s.link"
                                                style="width:100%"
                                                height="250"
                                                allow="accelerometer; autoplay;clipboard-write;encrypted-media;gyroscope;picture-in-picture"
                                                allowfullscreen>
                                            </iframe>
                                        <div class="card-body" style="cursor:pointer">
                                            
                                            <div class="mb-2">
                                                <h5>{{s.sub_topic}}</h5>
                                            </div>
                                            <div class="my-2 ">
                                              <p class="">{{s.topic}} <span class="badge badge-pill badge-warning">{{s.subject_code}}</span></p>
                                              <a href="/phet/client/simulations/view" class="btn btn-block btn-success" target="_blank">View</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-else class="alert alert-info shadow-sm">
                            <p>No record found</p>
                        </div>
                        </div>
                    </div>
                    <div class="text-right card-footer">
                        <pagination :links="sims.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
                    </div>
            </div>
            <!-- MODAL -->
            <b-modal size="xl" id="view" :title="'Viewing ' + current.sub_topic "> 
            <div class="card">
                <div class="card">
                    <div class="card-body">
                    <p>Your Streaming History for sub topic <b>{{current.sub_topic}}</b> topic <b>{{current.topic}}</b> Subject <b>{{current.subject_name}}</b></p>
                    <table class=" table table-responsive table-striped table-hover">
                        <thead>
                        <tr>
                            <th>Streamed Count</th>
                            <th>Last Watched</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td>{{user_streammed.watch_count}}</td>
                            <td>{{user_streammed.updated_at}}</td>
                        </tr>
                        </tbody>
                    </table>
                    </div>
                </div>
                <div class="card-">
                <div class="card-body">
                    <iframe :src="current.link"
                    style="width:100%"
                    height="550"
                    allowfullscreen>
                    </iframe>
                </div>
                </div>
            
            </div>
            </b-modal>
        </div>
    </transition>
  </div>
</template>

<script>
import toastr from "toastr";
import Main from '@/Layout/Wrappers/baseLayout'
import PageTitle from '@/Layout/Components/PageTitle'
import { library } from '@fortawesome/fontawesome-svg-core'
import Pagination from "@/Layout/Components/Pagination";
import VueElementLoading from "vue-element-loading";
import { bus } from "@/app.js"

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
    PageTitle,
    Pagination,
    'font-awesome-icon': FontAwesomeIcon,
    VueElementLoading,
  },
  data() {
    return {
      heading: 'Phet Simulations',
      subheading: '.',
      icon: 'pe-7s-keypad icon-gradient bg-tempting-azure',
       loading: false,
      filter: {division_id:"",phet_subject_id:""},
      sims: { data: [] },
      currentSim: {},
      current:{},
      phetTopics: [],
      phetSubjects: [],
      user_streammed:{},
     
    }
  },
  mounted() {
    this.getphetSubjects()
    this.getAllphetTopics()
    this.getAllSims()
    
  },
   methods: {
    searchData() {
      this.filter.search = this.search;
      this.getAllphetTopics();
    },
    getAllphetTopics() {
      this.loading = true;
      axios
        .post(this.route("phet.admin.manage_subjects_topics.topics.all"), { activeStatus:true })
        .then((res) => {
          this.phetTopics = res.data;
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
    getAllSims(filters = null, url = false){
        this.loading = true;
        let uri = url ? url : this.route("phet.client.simulations.all");
        axios
        .post(uri, { filters:filters })
        .then((res) => {
            this.sims = res.data;
            this.loading = false;

        })
        .catch((err) => {
            this.loading = false;
            this.$this.$swal("Error", "Unable to fetch active session-term", "error");

        })
            .finally(() => {
            this.loading = false;
        });
    },
    // method to get the next page of items
    getNextPage(k) {
      this.getAllSims(this.filter, k);
      this.currentPg = k
    },
    closeMe(param) {
      this.$bvModal.hide(param);
    },
    getphetSubjects()
    {
      axios
        .post(this.route("phet.admin.manage_subjects_topics.subjects.all"),{clientRequest:true})
        .then((res) => {
          this.phetSubjects = res.data;
        })
        .catch((err) => {
            this.$this.$swal("Error", "Something went wrong", "error");

        })
        .finally(() => {
        });
    },
    setCurrent(d) {
      localStorage.setItem("uxxbxxxi", JSON.stringify(d));
    },
   
  },
  layout: (h, page) => h(Main, [page]),
}
</script>

<style></style>
