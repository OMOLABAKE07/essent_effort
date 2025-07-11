<template>
    <div>
        <!-- <div class="card widget-chart widget-chart2 text-left"> -->
            <!-- <div class="widget-chart-content"> -->
                <!-- <div class="widget-chart-flex"> -->
                    <div class="row width">
                        <div class="widget-title col-12 col-md-12">
                            <i class="header-icon fa fa-search"></i>
                            <strong>Search Student/Teacher</strong>

                        </div>

                        <div class="input-group col-md-9 col-12">
                            <input type="text" autocomplete="off" class="form-control searchUser searchUserResponsiveScreen"
                                placeholder="User's Name or ID" v-model="filter.user">

                        </div>



                        <div class="col-md-3 col-12">
                            <b-dropdown no-flip text="Search" class="mb-2 mr-2" variant="primary" style="width:100%">
                                <button type="button" tabindex="0" class="dropdown-item"
                                    @click="searchUserButton(usertype.id)" width="40%" v-for="usertype in user_types"
                                    :key="usertype.id" :value="usertype.id">
                                    {{usertype.user_type_name}}
                                </button>
                            </b-dropdown>
                        </div>

                    </div>
                <!-- </div> -->
            <!-- </div> -->
        <!-- </div> -->

        <b-modal id="show_student_search" hide-footer :title="'Student\'s Search Result'">
            <showStudentSearch :my_modal="this.$bvModal" :searchFilter="filter" :searchType="userSelected" :user_data="user_data"/>
        </b-modal>

        <b-modal id="show_teachers_search" hide-footer :title="'Teacher\'s Search Result'">
            <showTeacherSearch :my_modal="this.$bvModal" :searchFilter="filter" :searchType="userSelected" :user_data="user_data"/>
        </b-modal>

    </div>
</template>

<script>
import VueElementLoading from 'vue-element-loading';
import showTeacherSearch from './showTeacherSearch';
import showStudentSearch from './showStudentSearch';

export default {
    props: [
        'user_data',
    ],

    components: {
        VueElementLoading,
        showTeacherSearch,
        showStudentSearch
    },
    data() {
        return {
            loading: false,
            user_types: {},
            search_type: '',
            user_type: '',
            users: [],
            filter: {
                user: ''
            },
            userSelected: '',
            user_data: this.user_data,
        }
    },
    mounted() {
        this.getUserType();
    },
    methods: {
        getUserType() {
            this.loading = true;
            axios
                .get(route("core.users.get_user_type"))
                .then((res) => {
                    this.user_types = res.data.data.filter(element => {
                        if ([1, 2, 5, 6].every(item => item != element.id))
                            return true;
                    })
                    //  console.log(this.user_types.id);
                })
                .catch((err) => { })
                .finally(() => {
                    this.loading = false;
                });

        },

        searchUserButton(id) {
            this.userSelected = id;

            if (this.filter.user == '') {
                this.users = [];
            } else {

                if (id == 4) {
                    this.loading = true;
                    this.$bvModal.show('show_student_search');

                } else if (id == 3) {
                    this.loading = true;
                    this.$bvModal.show('show_teachers_search');
                }
            }
        },

        // searchUser(id){
        //   console.log(id, 122)
        //         if(this.filter.user == ''){
        //         this.users = [];
        //         }else{

        //           if(id == 4){
        //             this.loading = true;
        //             this.$bvModal.show('show_student_search');

        //           }else if(id == 3){
        //           this.loading = true;
        //             this.$bvModal.show('show_teachers_search');
        //           }

        //         let uri = route("core.users.search_user_of_choice");
        //         axios
        //             .post(uri, { filters: this.filter, usertype: id })
        //             .then((res) => {
        //                 this.users = res.data.data;
        //                 this.users.forEach(user => {
        //                     if(user.mname == null){
        //                         Object.assign(user, { fullname: user.lname + '  ' + user.fname   });
        //                     }     else{
        //                         Object.assign(user, { fullname: user.lname + '  ' + user.fname + '  ' + user.mname   });
        //                     }           
        //                 });    
        //                  this.loading = false;
        //             })
        //             .catch((err) => {

        //               toastr.error("error Searching Record", "error");
        //                this.loading = false;
        //             })

        //             .finally(() => {
        //               this.loading = false;
        //             });
        //             this.users = [];
        //         }

        //     },

        setCurrUser(user) {
            this.users = [];
            this.filter.user = ''
            this.$inertia.visit('/profile/' + user.id);
        },

    },
}
</script>

<style scoped>
/* .list-group-item {
        border: 1px solid rgb(255 255 255 / 42%) !important;
    } */

    .searchUser{
        width:250px;
    }

    @media only screen and (max-width: 850px) {

        .searchUserResponsiveScreen{
        margin-bottom: 10px;
    }

    .width {
        width: 100%;
    }
        }
</style>