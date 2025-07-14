<template>
    <div>
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>
      <transition name="fade" mode="out-in">
        <div class="row">
          <div class="col-sm-12">
              <updatelin :session_id="sessionId" :schoolId="schoolId" :applicants="applicants"  :noLinCount="noLinCount"/>
          </div>
        </div>
      </transition>
    </div>
  </template>
  
  <script>
  import Main from "@/Layout/Wrappers/baseLayout";
  import PageTitle from "@/Layout/Components/PageTitle";
  import { library } from "@fortawesome/fontawesome-svg-core";
  import VueElementLoading from "vue-element-loading";
  import updatelin from "./updatelin.vue";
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
  import toastr from 'toastr';
  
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
      VueElementLoading,
      "font-awesome-icon": FontAwesomeIcon,
      updatelin
    },
    data () {
        return {
            heading: "LIN Update",
            subheading: "Update Bece applicants' LIN",
            icon: "pe-7s-plane icon-gradient bg-tempting-azure",
            loading: false,
            apploading: false,
            sessionId: '',
            schoolId: '',
            noLinCount: 0,
            applicants: {},
        }
    },
    methods : {
        getApplicants(sess, school_id) {
            this.apploading = true
            axios.post('/admission/admin/bece/lin/update/applicants', {session: sess, schoolId:  school_id})
                .then(res => {
                    this.applicants = res.data.data
                    if(this.applicants.length) {
                        let app = this.applicants.filter(applicant => {
                            if(!applicant.learner_id) return applicant.id
                        })
                        this.noLinCount = app.length
                    }
                })
                .finally(() => this.apploading = false)
        },
    },
    mounted() {
        const params = new Proxy(new URLSearchParams(window.location.search), {
            get: (searchParams, prop) => searchParams.get(prop),
        });
        this.sessionId = params.session_id,
        this.schoolId = params.schoolId
        this.getApplicants(params.session_id, params.schoolId)
    },
    layout: (h, page) => h(Main, [page]),
  }
  </script>
  
  <style>
  </style>
  