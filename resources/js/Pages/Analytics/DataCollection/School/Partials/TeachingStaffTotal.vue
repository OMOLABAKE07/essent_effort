<template>
    <div>
        <div>
            <VueElementLoading :active="downloadLoading" spinner="line-scale" color="var(--primary)" />
            <div>
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">LastName</th>
                            <th scope="col">FirstName</th>
                            <th scope="col">MiddleName</th>
                            <th scope="col">Sex</th>
                            <th scope="col">Phone</th>
                            <th scope="col">Email</th>
                            <th scope="col">View Profile</th>

                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(staff, index) in viewTeaching.data" :key='index'>
                            <th scope="row">{{index + 1}}</th>
                            <td>{{staff.lname}}</td>
                            <td>{{staff.fname}}</td>
                            <td>{{staff.mname}}</td>
                            <td>{{staff.sex}}</td>
                            <td>{{staff.phone}}</td>
                            <td>{{staff.email}}</td>
                            <td>
                                <inertia-link type="button" target="_blank" class="btn btn-primary btn-sm" :href="`/profile/${staff.user_id}`">
                                    View Profile
                                </inertia-link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div>

            <div class="pagination_style">
                <pagination class="pagination_style" :links="viewTeaching.links"
                    v-on:fetchDataFrom="getNextPage($event)"></pagination>
            </div>
        </div>
    </div>
</template>
  
<script>
import VueElementLoading from 'vue-element-loading'
import VueMask from 'v-mask'
import toastr from 'toastr'
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import Pagination from "@/Layout/Components/Pagination";


export default {
    props: ['user_data'],
    // props:[
    //     'my_modal','searchResult','searchFilter','searchType'
    // ],
    components: {
        VueMask,
        VueElementLoading,
        "font-awesome-icon": FontAwesomeIcon,
        Pagination
    },
    data() {
        return {
            loading: false,
            users: '',
            my_modal: Object,
            filters: {},
            downloadData: {},
            downloadLoading: false,
            TeachersSex:'',
            viewTeaching:{}

        }
    },

    methods: {
        closeMe() {
            this.my_modal.hide("show_data");
        },
        getNextPage(k) {
            this.getTeachersStaffs(k)
        },

        // getTeachersStaffs() {
        //     this.loading3 = true;
        //     axios
        //         .get(route("datacollection.admin.school.getTeachersTypes", { school_id: this.user_data },

        //         ))
        //         .then((res) => {
        //             this.TeachersTypeCount = res.data.data;
        //             this.viewTeaching = res.data.viewTeaching;
        //             console.log(this.viewTeaching);


        //         })
        //         .catch((err) => { })
        //         .finally(() => {
        //             this.loading3 = false;
        //         });
        // },

        getTeachersStaffs(url = false) {
            this.loading3 = true;
            this.filters.school_id = this.user_data;

            let uri = url ? url : "/datacollection/admin/school/getTeachersTypes";
            axios({
                url: uri,
                method: 'post',
                data: {
                    filters: this.filters,
                },
            })
                .then((res) => {
                    this.viewTeaching = res.data.viewTeaching;
                })
                .catch((err) => { })
                .finally(() => {
                    this.loading3 = false;
                });
        },
        
    },



    created() {

    },

    mounted() {
        this.getTeachersStaffs();
    },
}
</script>
  
<style>

</style>
  