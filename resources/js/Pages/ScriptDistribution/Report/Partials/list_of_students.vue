<template>
  <transition name="fade" mode="out-in">
    <div>
      <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />

       <div class="pt-4">
          <tabs
          :tabs="tabs"
          :currentTab="currentTab"
          :wrapper-class="'body-tabs shadow-tabs'"
          :tab-class="'tab-item'"
          :tab-active-class="'tab-item-active'"
          :line-class="'tab-item-line'"
          @onClick="handleClick"
        />
      </div>

    <div class="col-md-12" v-if="currentTab === 'tab1'">
        <b-card class="mb-3" no-body>
              <div class="row">
                  <div class="col-md-12">
                    <uploaded :uploadedStudents="uploadedStudents" :school_name="school_name" :subject_name="subject_name"/>
                  </div>
              </div>
        </b-card>
    </div>
    <div class="col-md-12" v-if="currentTab === 'tab2'">
      <b-card class="mb-3" no-body>
          <div class="row">
              <div class="col-md-12">
                <yetToUpload :unUploadedStudents="unUploadedStudents" :school_name="school_name" :subject_name="subject_name" />
              </div>
          </div>
      </b-card>
    </div>

    </div>
  </transition>
</template>
<script>
  import Main from '@/Layout/Wrappers/baseLayout'
  import PageTitle from '@/Layout/Components/PageTitle'
  import VuePerfectScrollbar from "vue-perfect-scrollbar";
  import VueElementLoading from "vue-element-loading";
  import Slick from "vue-slick";
  import Spinner from "vue-spinkit";

  import uploaded from "@/Pages/ScriptDistribution/Report/uploaded";
  import yetToUpload from "@/Pages/ScriptDistribution/Report/yetToUpload";
  import Trend from "vuetrend";
  import Tabs from 'vue-tabs-with-active-line';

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
  const TABS = [{
      title: '<i class="badge badge-pill badge-primary">1</i> Result completely uploaded.',
      value: 'tab1',
      disabled: false,
    }, {
      title: '<i class="badge badge-pill badge-primary">2</i>  Result Yet to be completely uploaded.',
      value: 'tab2',
      disabled: false,
    }];

  export default {
    props:[
        'current','sch_id','session','school_name','subject_name','exam_type'
    ],
    components: {
      PageTitle,
      VuePerfectScrollbar,
      VueElementLoading,
      Slick,
      "font-awesome-icon": FontAwesomeIcon,
      trend: Trend,
      Spinner,
      Tabs,
      yetToUpload,
      uploaded,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    tabs: TABS,
    currentTab: 'tab1',
    unUploadedStudents:{},
    uploadedStudents:{},
    loading:false,
  }),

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
        closeMe() {
            this.my_modal.hide("list_of_students");
        },
        getStudentList(){
          this.loading=true
          let data ={
            sub_id:this.current,
            sch_id:this.sch_id,
            session:this.session,
            exam_type:this.exam_type
          }
          let url = this.route('learners_enrollment.bece.script_distribution.admin.report.get_student_list');
            axios.post(url, {filters:data})
            .then(res => {
                this.uploadedStudents = res.data.uploadedStudents;
                this.unUploadedStudents = res.data.unUploadedStudents;
                // console.log(this.uploadedStudents);
              this.loading=false
            }).catch(err=>{
                this.loading=false
            })
        },
    },
    mounted(){
      this.getStudentList()
    }
};
</script>
