<template>
    <div class="badge-holder py-2 pl-3">
        <div>
            <h4>Weekly Learning Badge</h4>
        </div>
        <div class="row">
            <!-- Chevron Left Control -->
            <div class="col-1 d-flex align-items-center justify-content-center">
                <i @click="prevCard" class="fa fa-chevron-left text-white control" style="cursor: pointer;"></i>
            </div>
            
            <!-- Card Carousel Wrapper -->
            <div class="col-md-10 col-9 overflow-hidden">
                <div  class="d-flex gap"
                :style="`transform: translateX(${currentPosition}px); transition: transform 0.5s ease;`">
                <VueElementLoading :active="badgeloading" spinner="line-scale" color="var(--primary)" />
                    <div class="card weekly-cards" width="10%">
                        <div class="card-body">
                            <h5 class="card-title">Weekly streak</h5>
                            <img src="/images/reward-cup.png" width="100%" alt="reward cup">
                        </div>
                    </div>

                    <div class="card weekly-cards" v-for="(badge, index) in badgePoint" :key="index">
                        <div class="card-body">
                            <h5 class="card-title text-center weeks-font font-weight-bold">{{ badge.week_name }}
                            </h5>
                            <div class="card-text">
                                <div class="text-center" v-if="badge.earned_points_percentage === null">
                                    <img src="/images/silver-diamond.png" width="50%" alt="reward">
                                </div>
                                <div class="text-center" v-else>
                                    <img src="/images/gold-diamond.png" width="50%" alt="reward">
                                </div>

                                <h6 class="text-center">
                                    <!-- Show total points earned or placeholder -->
                                    <span v-if="badge.earned_points_percentage">{{ badge.earned_points_percentage }}
                                        points</span>
                                    <span v-else style="color:rgba(0, 0, 0, 0.13)">No points</span>
                                </h6>

                                <div class="text-center back-green">
                                    <!-- Conditional Rendering based on status -->
                                    <i v-if="badge.status === 'approved'" class="fa fa-check text-white"></i>
                                    <span style="cursor: pointer;" v-else-if="badge.status === 'pending'"
                                        @click="claimBagde(badge.week_id)"
                                        class="class text-white font-weight-bold">Claim
                                    </span>
                                    <div v-else-if="badge.status === null" class="text-center back-grey">
                                        <i class="fa fa-lock"></i>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
            
            <!-- Chevron Right Control -->
            <div class="col-1 d-flex align-items-center justify-content-center">
                <i @click="nextCard" class="fa fa-chevron-right text-white control" style="cursor: pointer;"></i>
            </div>
        </div>
        <!-- <div v-else class="d-flex justify-content-center text-center align-items-center">
            <i class="fa fa-spinner fa-pulse fa-1x"></i>
        </div> -->

    </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";

export default {
    components: {
        VueElementLoading
        
    },
    layout: (h, page) => h(Main, [page]),
    data() {
        return {
            loading: false,
            badgeloading: false,
            chatComponentKey: 0,
            currentPosition: 0,
            cardWidth: 0,
            tab: 'tab1',
            tab2: 'tab2',

            badgePoint: "",
            totalCards: "",
            maxTranslate: "",
            visibleCards: ""
        }
    },

    metaInfo() {

    },
    methods: {
        claimBagde(weekId) {
            this.badgeloading = true; 
            axios
                .post('/digital_class/student_lesson_note/claim-badge-point-quiz-main',
                    {
                        week_id: weekId
                    }
                )
                .then((response) => {
                    // this.showModal3 = false;
                    this.getAllBadgePoints()
                    toastr.success(response.data.message);
                })
                .catch((error) => {
                    // Handle error
                    toastr.error('Error in claiming point', error.response.data.error);
                })
                .finally(() => {
                    this.badgeloading = false; // Reset loading state
                });
        },

        getAllBadgePoints() {
            this.badgeloading = true;
            axios
                .get("/digital_class/student_lesson_note/get-all-badge-point")
                .then((res) => {
                    this.badgePoint = res.data.badge_points;

                })
                .catch((err) => {
                })
                .finally(() => {
                    this.badgeloading = false;
                });
        },
        initCarousel() {
            const $ = require('jquery');
            require('bootstrap');
            $('#demo').carousel();
        },
        setVisibleCards() {
            const containerWidth = this.$el.querySelector('.weekly-cards').offsetWidth; // Get the width of the parent container
            let cardCount; // Number of visible cards

            // Determine the number of visible cards based on screen size
            if (window.innerWidth <= 576) {
                cardCount = 2; // Mobile
            } else if (window.innerWidth <= 800) {
                cardCount = 4; // Tablet
            } else {
                cardCount = 8; // Desktop
            }

            this.visibleCards = cardCount;

            // Calculate the card width dynamically
            this.cardWidth = (containerWidth / this.visibleCards) - (10 * (this.visibleCards - 1) / this.visibleCards); // Adjust for margins

            this.totalCards = 16; // Total number of cards

            // Calculate maxTranslate to allow scrolling until the last card is fully visible
            this.maxTranslate = -(this.totalCards - this.visibleCards) * this.cardWidth;

            // Update maxTranslate when the screen size changes
            window.addEventListener('resize', () => {
                this.setVisibleCards(); // Recalculate everything on resize
            });
        },

        nextCard() {
            // Move one card at a time, but ensure you don't go beyond the maxTranslate
            const newPosition = this.currentPosition - this.cardWidth;
            if (newPosition >= this.maxTranslate) {
                this.currentPosition = newPosition;
            } else {
                this.currentPosition = this.maxTranslate; // Stop at the last card
            }
            this.chatComponentKey++; 
        },

        prevCard() {
            // Move one card at a time, but ensure you don't go beyond the start (0 position)
            const newPosition = this.currentPosition + this.cardWidth;
            if (newPosition <= 0) {
                this.currentPosition = newPosition;
            } else {
                this.currentPosition = 0; // Stop at the first card
            }
            this.chatComponentKey++;
        },

    },
    computed: {
    },

    created() {

    },

    mounted() {
        this.initCarousel();
        this.$nextTick(() => {
            // Dynamically calculate the card width including margin
            this.cardWidth = this.$el.querySelector('.card').offsetWidth + parseInt(getComputedStyle(this.$el.querySelector('.card')).marginRight);
            this.setVisibleCards();
        });
        // Recalculate visible cards and max translate on resize
        window.addEventListener('resize', this.setVisibleCards);

        this.getAllBadgePoints()
    },

    beforeDestroy() {
        window.removeEventListener('resize', this.setVisibleCards);
    },

    watch: {
        
    },
};
</script>

<style scoped>
.weekly-cards {
    height: 160px;
    border: 0.9px dashed black;
    border-radius: 8px;
    min-width: 10%;
    flex-shrink: 0;
    margin-right: 20px;
}

.weekly-cards:last-child {
    margin-right: 10px;
}

.weeks-font {
    font-size: 10px;
    font-weight: 500;
}

.overflow-hidden {
    overflow: hidden;
}

.student-name {
    color: #0A6914;
    font-size: 18px;
    font-weight: 500;
}

.back-green {
    background-color: #0A6914;
    border-radius: 4.42px;
    padding: 1.5px;
}

.back-grey {
    background-color: #bababa;
    border-radius: 4.42px;
    padding: 1.5px;
    color: #5e6067;
}

.control {
    font-size: 20px;
}

.welcome-text h4 {
    color: black;
    font-size: 20px;
    font-weight: 600;
}

.welcome-text h6 {
    color: black;
    font-size: 9.58px;
    font-weight: 400;
}

.badge-holder {
    background-image: linear-gradient(90deg, #169655 0%, #406753 94%);
    border-radius: 5px;
    overflow: hidden;
    width: 100%;
    height: 100%;
    /* position: relative; */
}

.badge-holder h4 {
    color: white;
    font-size: 18px;
    font-weight: 500;
}

.l-progress {
    color: black;
    font-size: 19.33px;
    font-weight: 600
}

.view h6,
.general h6 {
    font-size: 15px;
}

.tab {
    padding: 2px;
    cursor: pointer;
}

.tab.active {
    background-color: #086914;
    color: white;
    padding: 2px;
    border-radius: 25px;
}

.claim {
    font-size: 12px;
    color: #E9E2E2;
    font-weight: 500;
}

.text {
    color: #666666;
    font-size: 12.18px;
    font-weight: 500;
}

@media only screen and (min-width: 360px) and (max-width: 800px) {
    .weekly-cards {
        height: auto;
        min-width: 45%;
        margin-right: 10px;
    }

    .weekly-cards:last-child {
        margin-right: 0px;
    }

    .general h6 {
        font-size: 13px;
    }

    .tab {
        padding: 2px;
        cursor: pointer;
    }

    .control {
        font-size: 10px;
    }

    .tab.active {
        background-color: #086914;
        color: white;
        padding: 2px;
        border-radius: 25px;
    }

    .l-progress {
        color: black;
        font-size: 14.33px;
        font-weight: 600
    }

}

@media (min-width: 801px) and (max-width: 1024px) {
    .weekly-cards {
        height: auto;
        min-width: 25%;
        margin-right: 10px;
    }

    .view h6,
    .general h6 {
        font-size: 15px;
    }

    .tab {
        padding: 2px;
        cursor: pointer;
    }

    .control {
        font-size: 18px;
    }

    .tab.active {
        background-color: #086914;
        color: white;
        padding: 2px;
        border-radius: 25px;
    }
}
</style>

