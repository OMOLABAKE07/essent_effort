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
              <MakePayment :session_id="sessionId" :schoolId="schoolId" :applicants="applicants" />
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
  import MakePayment from "./MakePayment.vue";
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
      MakePayment
    },
    data () {
        return {
            heading: "BECE Result Payment",
            subheading: "Service charge fee payment to view BECE result for school",
            icon: "pe-7s-plane icon-gradient bg-tempting-azure",
            loading: false,
            apploading: false,
            sessionId: '',
            schoolId: '',
            applicants: {},
        }
    },
    methods : {
        getApplicants(sess, school_id) {
            this.apploading = true
            axios.post('/admission/admin/bece/lin/update/applicants', {session: sess, schoolId:  school_id})
                .then(res => {
                    this.applicants = res.data.data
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
  