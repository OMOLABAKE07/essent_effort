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
                        <tr v-for="(staff, index) in qualificationDetails.data" :key='index'>
                            <th scope="row">{{index + 1}}</th>
                            <td>{{staff.lname}}</td>
                            <td>{{staff.fname}}</td>
                            <td>{{staff.mname}}</td>
                            <td>{{staff.sex}}</td>
                            <td>{{staff.phone}}</td>
                            <td>{{ staff.email }}</td>
                            <td>
                                
                                    <inertia-link type="button" target="_blank" class="btn btn-primary btn-sm"
                                        :href="`/profile/${staff.user_id}`">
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
                <pagination class="pagination_style" :links="qualificationDetails.links"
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
    props: ['Qualification_id', 'user_data'],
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
            TeachingStaff: '',
            qualificationDetails:'',

        }
    },

    methods: {
        closeMe() {
            this.my_modal.hide("show_data");
        },
        getNextPage(k) {
            this.getQualificationDetails(k)
        },

        // getQualificationDetails() {
        //     this.loading = true;
        //     axios
        //         .get(route("datacollection.admin.school.getQualificationDetails", { school_id: this.user_data, qualification_id: this.Qualification_id },
        //         ))
        //         .then((res) => {

        //             this.qualificationDetails = res.data.data;
        //         })
        //         .catch((err) => { })
        //         .finally(() => {
        //             this.loading = false;
        //             // this.chatComponentKey1 += 1;

        //         });
        // },

        getQualificationDetails(url = false) {
            this.loading = true;
            this.filters.school_id = this.user_data;
            this.filters.qualification_id = this.Qualification_id;

            let uri = url ? url : "/datacollection/admin/school/getQualificationDetails";
            axios({
                url: uri,
                method: 'post',
                data: {
                    filters: this.filters,
                },
            })
                .then((res) => {
                    this.qualificationDetails = res.data.data;
                })
                .catch((err) => { })
                .finally(() => {
                    this.loading = false;
                });
        },

        visitProfile(data) {
            this.loading = true;
            this.$inertia.visit('/profile/' + data.id);

        },

    },



    created() {

    },

    mounted() {
        this.getQualificationDetails();
    },
}
</script>
  
<style>

</style>
  