<template>
  
  <div class="card-body">
        <VueElementLoading
            :active="loading"
            spinner="line-scale"
            color="var(--primary)"
          />
          <div class="row" v-if="users.length" >

            <div class="col-md-12 col-12 panel-footer scroll-area-xl" >
               
              
                  <ul class="list-group" >
                      <li v-for="user in users" :key="user.id" class="list-group-item " id="hover" style="cursor:pointer" @click="getSchool(user)">
                        <div class="row text-center" >
                          <div class="col-md-2 ">
                            <img :src="user.school_logo" alt="" class=" image image_mobile mr-2" > 

                          </div>
                          <div class="col-md-7">
                            <a  :href="'/datacollection/admin/school/school_index/'+user.id" style="text-decoration:none;">
  
                              {{ '(' + user.school_name + ')' }} <br>
                              {{ '(' + user.school_type.type + ')' }} {{ '(' + user.school_category + ')'}}
                            </a>

                          </div>
                          <div class="col-md-2 mt-3 " v-if="user.school_code">
                            <p class="badge badge-danger font-weight-bold">{{ user.school_code}}</p> <br>
                          </div>
                          <div class="col-md-1"></div>
                        </div>
                          
                      </li>
                  </ul>

            </div>
    
          </div>

          <div class="row" v-else-if="users.length == ''">
            <div class="col-md-12 col-12 badge badge-dark text-center p-3">          
              No User Record Found
            </div>

          </div>
        <div class="d-block text-right mt-3">
          <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
            Close
          </button>
        </div>
      
  </div>
</template>

<script>
import VueElementLoading from 'vue-element-loading'
import VueMask from 'v-mask'
import toastr from 'toastr'
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";


export default {
  props: {
    my_modal: Object,
    searchFilter: Object,
  },
// props:[
//     'my_modal','searchResult','searchFilter','searchType'
// ],
  components: {
    VueMask,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
  },
  data() {
    return {
    loading: false,
    users:'',
   
    }
  },

  methods: {
    closeMe() {
      this.$page.errors = {}
      this.my_modal.hide('show_school_search')
      
    },

    

    searchUser(){
            if(this.searchFilter == ''){
            }else{

                this.loading = true;
                this.$bvModal.show('show_school_search');



            // this.loading = true;
            let uri = route("core.structure.school.search_school");
            axios
                .post(uri, { filters: this.searchFilter})
                .then((res) => {
                    this.users = res.data.data;
                    this.users.forEach(user => {
                        if(user.mname == null){
                            Object.assign(user, { fullname: user.lname + '  ' + user.fname   });
                        }     else{
                            Object.assign(user, { fullname: user.lname + '  ' + user.fname + '  ' + user.mname   });
                        }           
                    });    
                     this.loading = false;
                })
                .catch((err) => {

                  toastr.error("error Searching Record", "error");
                   this.loading = false;
                })

                .finally(() => {
                  this.loading = false;
                });
                this.users = [];
            }
        
        },

        getSchool(school) {
        this.loading = true;
        axios
          .this.$inertia.post(route("datacollection.admin.school.school_index",{id:school.id}))
          .then((res) => {
            this.distr_per_lga = res.data.data
          })
          .catch((err) => {})
          .finally(() => {
            this.closeMe();
            this.loading = false;
          });
      },

    //   getSchool(user){
    //     this.loading = true;
    //     // this.$inertia.visit('/profile/'+user.id);
    //     this.$inertia.visit('/datacollection/admin/school/studentClassSchAnalytics/'+user.id);
    // },
  },

  

  created(){
    this.searchUser();
  },

  mounted() {
    
  },
}
</script>

<style>
.none {
        display:none !important;
    }

    .modal-body{
        max-height: 80vh;
        overflow-y: auto;
    }

    .image{
      height:100%;
      width:100%; 
      border-radius:50%;
    }

      @media (max-width: 370px) {

        .image_mobile{

          height: 40%;
          width: 40%;
          border-radius: 50%;
        }
  
      }
</style>
