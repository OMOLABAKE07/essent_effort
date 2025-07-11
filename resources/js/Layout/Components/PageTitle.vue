<template>
  <div class="app-page-title">
    <div class="page-title-wrapper">
      <div class="page-title-heading">
        <div class="page-title-icon">
          <i :class="icon" />
        </div>
        <div>
          {{ heading }}
          <div class="page-title-subheading">
            {{ subheading }}
          </div>

        </div>

      </div>
        <!-- <input type="text"  class="form-control" id="" v-model="filter.user" style="width: 40%; margin-left: 30%;" @keyup="searchUser"/>
        <div class="panel-footer bg-light" v-if="users.length" style="position:absolute; z-index:1000;left: 20%;top: 90%; width: 38%;">
              <ul class="list-group">
                  <li v-for="user in users" :key="user.id" class="list-group-item" id="hover" @click="setCurrUser(user)">
                    <img :src="user.image" alt="" class="mr-2" style="height:10%; width:10%; border-radius:50%;"> {{user.fullname + '  '+ ' - '+'  ' + '('+ user.userid + ')'}}
                  </li>
              </ul>
        </div> -->

        <div class="position-absolute font-weight-bold text-center d-flex" style="right:0;" sty>
          <div
            class="mr-5 mt-4 mb-0"
            v-if="$page.props.auth.school.school_category == 'private' && $page.props.auth.user.user_type_id == 3"
            >
            <!-- <button class="btn btn-alternate" @click="applyForTEACh">
            	OgunTEACh Screening Test Center
            </button> -->
			<inertia-link href="/ogun_teach/centre" class="btn btn-alternate" >
            	OgunTEACh Screening Test Center
            </inertia-link>
          </div>
          <div v-if="$page.props.auth.school.school_code" class="mt-2">
            <span style="font-size:9px;">SCHOOL CODE <br /><code style="font-size:23px;">{{$page.props.auth.school.school_code}}</code></span>
          </div>
        </div>
    </div>
  </div>
</template>

<script>
import { library } from "@fortawesome/fontawesome-svg-core";
import { faStar, faPlus } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faStar, faPlus);

export default {
  components: {
    "font-awesome-icon": FontAwesomeIcon,
  },
  props: {
    icon: String,
    heading: String,
    subheading: String,
  },
  data () {
    return {
      // users : [],
      // filter : {},
    }
  },
  methods : {
    // setCurrUser(user){
    //  this.$inertia.visit('/profile/'+user.id);
    // },
    // searchUser(){

    //     if(this.filter.user == ''){
    //       this.users = [];
    //     }else{

    //       let uri = route("core.users.search_user");
    //       axios
    //           .post(uri, { filters: this.filter })
    //           .then((res) => {
    //               this.users = res.data.data;
    //               this.users.forEach(user => {
    //                   if(user.mname == null){
    //                       Object.assign(user, { fullname: user.lname + '  ' + user.fname   });
    //                   }     else{
    //                       Object.assign(user, { fullname: user.lname + '  ' + user.fname + '  ' + user.mname   });
    //                   }
    //               });
    //           })
    //           .catch((err) => {
    //               toastr.error("error Searching Reord", "error");
    //           })
    //           this.users = [];
    //     }

    // },

    applyForTEACh() {
      this.$swal({
        icon: "info",
        title: "Are you sure you want to apply for Ogun TEACh?",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          axios
            .post(this.route("ogun_teach.teacher_apply"))
            .then((res) => {
              this.$inertia.visit("/ogun_teach/teach");
            })
            .catch((err) => {
              console.log(err.response.message);
            })
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
  }
};
</script>
