<template>
  <div :class="headerbg" class="app-header header-shadow">
    <div class="logo-src" />
    <div class="app-header__content">
      <div class="app-header-left">
    
          <div class="font-weight-bold mr-4"  v-if="$page.props.auth.school.school_logo">
            <img width="42" height="50" :src="$page.props.auth.school.school_logo" alt="" class="rounded" />
            {{ $page.props.auth.school.school_name }} 
          </div>

        
        <SearchBox v-if="$page.props.auth.user.user_type_id != 4 && $page.props.auth.user.user_type_id != 7" />

        <!-- <MegaMenu/> -->
        <div  class="sch-name sch-name-hide" style="padding-right:10px; text-transform: capitalize !important; position:absolute; right: 260px;">Active Term: <br> <small>{{$page.props.active_week.session_term.session.session_name + ' | ' + $page.props.active_week.session_term.term.term_name + ' | ' + $page.props.active_week.week.week_name}}</small></div>
      </div>
      <div class="app-header-right">
        <div class="text-success logged-in-as" v-if="previousUser">
            You Are currently Logged in as {{$page.props.auth.user.lname}} {{$page.props.auth.user.fname}} {{$page.props.auth.user.mname}}
          <button class="btn btn-primary btn-sm p-0 px-1"  @click="doLogin(previousUser)">
            Return to my Account
          </button>
        </div>
        <UserArea />
      </div>
    </div>
    <div class="app-header__mobile-menu">
      <div>
        
        <button
          type="button"
          class="hamburger close-sidebar-btn hamburger--elastic"
          v-bind:class="{ 'is-active': isOpen }"
          @click="toggleMobile('closed-sidebar-open')"
        >
          <span class="hamburger-box">
            <span class="hamburger-inner"></span>
          </span>
        </button>
      </div>
    </div>
    <div class="app-header__menu">
      <span>
        <b-button
          class="btn-icon btn-icon-only"
          variant="primary"
          size="sm"
          v-bind:class="{ active: isOpenMobileMenu }"
          @click="toggleMobile2('header-menu-open')"
        >
          <div class="btn-icon-wrapper">
            <font-awesome-icon icon="ellipsis-v" />
          </div>
        </b-button>
      </span>
    </div>
  </div>
</template>

<script>
import SearchBox from "./Header/SearchBox";
import MegaMenu from "./Header/MegaMenu";
import HeaderDots from "./Header/HeaderDots";
import UserArea from "./Header/HeaderUserArea";

import { library } from "@fortawesome/fontawesome-svg-core";
import { faEllipsisV } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faEllipsisV);
export default {
  name: "Header",
  components: {
    SearchBox,
    MegaMenu,
    HeaderDots,
    UserArea,
    "font-awesome-icon": FontAwesomeIcon,
  },

  data() {
    return {
      isOpen: false,
      isOpenMobileMenu: false,
      previousUser : {},
      session: '',
      term: '',
      show: false,
      week: '',
      end: '',
       users : [],
      filter : {},
    };
  },
  props: {
    headerbg: String,
  },
  methods: {
    toggleMobile(className) {
      const el = document.body;
      this.isOpen = !this.isOpen;

      if (this.isOpen) {
        el.classList.add(className);
      } else {
        el.classList.remove(className);
      }
    },
    getPreviousLoggedUser(){
      axios
        .get("/previousLoggedUser")
        .then((res) => {
          this.previousUser = res.data;
        })
        .catch((err) => {});
    },
    
    doLogin(rec){
      this.$swal({
        icon: "info",
        title: "You want to login back as the previous user " + rec.lname,
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          // this.$swal("Info", "Cannot delete question.", "info");
          this.$inertia.visit(route("dologinback"), {
            method: "post",
            data: rec,
            onFinish: (page) => {
              location.reload();
            },
          });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },

    getActiveWeek() {
      axios
          .get(this.route("core.structure.calendar.week.active"))
          .then(res => {
          
              if (res.data.data.session) {
                  this.show = true

                  var data = res.data.data
                 
                  this.session = data.session.session_name
                  this.term = data.term.term_name
                  this.week = "week 1"
                  this.end = "week 12"
              }                                       
          });
    },
   
    toggleMobile2(className) {
      const el = document.body;
      this.isOpenMobileMenu = !this.isOpenMobileMenu;

      if (this.isOpenMobileMenu) {
        el.classList.add(className);
      } else {
        el.classList.remove(className);
      }
    },
  },
  mounted (){
    this.getPreviousLoggedUser();
  }
};
</script>
<style scoped>

.logged-in-as{
  position: absolute;
    width: 100%;
    left: 0%;
    bottom: -22px;
    background: #c0dbb9 !important;
    text-align: center;
    color: black !important;
}
@media (max-width:778px) {
  .logged-in-as{
    bottom: 7px;
}
}
</style>