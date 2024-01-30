<template>
  <transition name="fade" mode="out-in">
    <div>
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

        <!-- <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
                <li class="breadcrumb-item"><inertia-link :href="$route('learning.index')">E-Learning</inertia-link></li>
                <li class="breadcrumb-item active" aria-current="page">Classroom</li>
            </ol>
        </nav>  -->

        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div
            class="row mb-4"
            style="border-bottom: 1px solid #dddddd !important"
        >
            <div class="col-md-3">
                <div
                    class="card mb-3 widget-content"
                    style="height: 80px"
                >
                    <div class="widget-content-wrapper">
                        <div class="widget-content-left">
                            <div class="widget-heading">Total</div>
                            <div class="widget-subheading">
                                Reg. Students
                            </div>
                        </div>
                        <div class="widget-content-right">
                            <div
                                class="widget-numbers text-success"
                            >
                                <span>
                                    15
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div
                    class="card mb-3 widget-content"
                    style="height: 80px"
                >
                    <div class="widget-content-wrapper">
                        <div class="widget-content-left">
                            <div class="widget-heading">Average</div>
                            <div class="widget-subheading">
                                Student Views
                            </div>
                        </div>
                        <div class="widget-content-right">
                            <div
                                class="widget-numbers text-success"
                            >
                                <span>7</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- <div class="col-md-3">
                <div
                    class="card mb-3 widget-content"
                    style="height: 80px"
                >
                    <div class="widget-content-wrapper">
                        <div class="widget-content-left">
                            <div class="widget-heading">Total</div>
                            <div class="widget-subheading">
                                Week Ratings
                            </div>
                        </div>
                        <div class="widget-content-right">
                            <div
                                class="widget-numbers text-success"
                            >
                                <span>{{ stat.totalRate }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->
            <div class="col-md-3">
                <div class="card mb-3 widget-content">
                    <div class="widget-content-wrapper">
                        <div class="widget-content-left">
                            <div class="widget-heading">
                                School Rating
                            </div>
                            <rate
                                :length="5"
                                :value="stat.avgRating"
                                :readonly="true"
                            />
                        </div>
                        <div class="widget-content-right">
                            <div
                                class="widget-numbers text-success"
                            >
                                <span> {{ stat.avgRating }} </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card mb-3 widget-content">
                    <div class="widget-content-wrapper">
                        <div class="widget-content-left">
                            <div class="widget-heading">
                                General Rating
                            </div>
                            <rate
                                :length="5"
                                :value="stat.avgRating"
                                :readonly="true"
                            />
                        </div>
                        <div class="widget-content-right">
                            <div
                                class="widget-numbers text-success"
                            >
                                <span> {{ stat.generalAvgRating }} </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="main-card mb-3 card shadow" style="min-height:600px">
            <div class="card-header">
              <i class="header-icon pe-7s-display1 icon-gradient bg-plum-plate"></i>Lesson Note content
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8 mb-3">
                         <Note v-if="JSON.parse(lesson.content).word" :docs="JSON.parse(lesson.content).word" :lsID="lesson.id"></Note>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card mb-3">
                          <div class="card-body">
                            <div class="row">
                              <div class="col-md-12 mb-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                      <span class="input-group-text">School LGA</span>
                                    </div>
                                    <select
                                      class="form-control custom-select"
                                      v-model="filters.lga"
                                      @change="getSchool(filters)"
                                    >
                                      <option value="">--Choose LGA--</option>
                                      <option v-for="lga in lgas" :value="lga.id" :key="lga.id">{{lga.lganame}}</option>
                                    </select>
                                </div>
                              </div>
                              <div class="col-md-12 mb-2">
                                  <span v-if="schoolLoading == true">
                                    <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                  </span>
                                  <span>
                                    <v-select label="school_name"  v-model="filters.school_id" :options="schools" @input="showSchoolInfo(filters);"></v-select>
                                  </span>
                              </div>
                              <div class="col-md-4 mb-2 d-flex align-items-center">
                                  <button
                                      class="btn btn-sm btn-alternate btn-block"
                                      @click=fetchData
                                  >
                                      FETCH
                                  </button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <Forum v-if="lesson" :modelID="lesson.id" :model="'lessonNote'" :sendChat="false"></Forum>
                    </div>
                </div>
            </div>
        </div>

    </div>
  </transition>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import Note from "./Note";
import Forum from "../Forum/Index.vue";

import Trend from "vuetrend";
import Tabs from 'vue-tabs-with-active-line';
import vSelect from 'vue-select'
import rateTeacher from "./RateTeacher";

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

  const TABS = [{
      title: 'Note.',
      value: 'tab1',
      disabled: false,
    }, {
      title: 'Video.',
      value: 'tab2',
      disabled: false,
    }]
  library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

  export default {
    props: {
      lesson: Object,
    },
    components: {
      PageTitle,
      VuePerfectScrollbar,
      VueElementLoading,
      Slick,
      "font-awesome-icon": FontAwesomeIcon,
      trend: Trend,
      Spinner,
      Tabs,
      Note,
      Forum,
      'v-select': vSelect,
      rateTeacher
    },
    layout: (h, page) => h(Main, [page]),
    data () {
      return {
    heading: "View Lesson Note content",
    // this.lesson.staff_subject.scheme_of_work.subject.subject_name,
    subheading:"",
    // heading: this.lesson.staff_subject.scheme_of_work.subject.subject_name,
    // subheading:
    //   this.lesson.staff_subject.scheme_of_work.topic,
    icon: "vsm-icon pe-7s-display1",
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    loading: false,
    filters: {
      lga:'',
      school_category: 'public',
      school_type: '',
      school_id: ''
    },
    schools: [],
    lgas: {},
    sch_n: '',
    form: {
      school_id: ''
    },
    stat: {
      avgRating: 3,
      generalAvgRating: 5
    },
    schoolLoading: false,
    selectedClass: '',
    selectedSubject: '',
    selectedSesTerm: '',
     tabs: TABS,
    currentTab: 'tab1',
    }},
  metaInfo() {
    return {
        title: "Digital Class - Lesson Notes"
    };
  },
  methods: {
      handleClick(newTab) {

        var tab = newTab.replace('tab', '')
        if(tab == '1'){
            this.currentTab = newTab;
        }
        if(tab == '2'){
            this.currentTab = newTab;
          }

      },
      getSchool(filters=null){
        this.filters.school_id = {}
        this.schools = []
        this.form.school_id = ''
        let uri = this.route('core.structure.school.get')

        if(this.filters.lga) {
          this.schoolLoading = true
          axios
            .post(uri, { filters: filters })
            .then((res) => {
              this.schools = res.data.data;
            })
            .catch((err) => {
            })
            .finally(() => {
              this.schoolLoading = false
            })
        }
      },
      fetchMoestLgas() {
        axios.get(this.route('api.get_moest_lga'))
        .then(res => {
          this.lgas = res.data;
        })
      },
      showSchoolInfo(data) {
          this.sch_n = data.school_id.school_name;
          this.form.school_id = data.school_id.id;
      },
      fetchData() {
        eventBus.$emit("fetchMessages", this.form)
      }
  },
  mounted : function(){
   this.fetchMoestLgas()
  },


};
</script>
  <style scoped>

</style>


