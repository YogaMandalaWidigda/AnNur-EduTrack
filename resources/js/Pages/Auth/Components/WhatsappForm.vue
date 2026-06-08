<script setup>
import { ref, onMounted } from 'vue';
import { useForm } from '@inertiajs/vue3';
import PesanErrorInput from '@/Components/PesanErrorInput.vue';

const otpSent = ref(false);
const otpDigits = ref(['', '', '', '', '', '']);
const otpInputs = ref([]);

const whatsappForm = useForm({
    no_hp: '',
    otp: '',
    remember: false,
});

onMounted(() => {
    const savedNoHp = localStorage.getItem('remember_no_hp');
    if (savedNoHp) {
        whatsappForm.no_hp = savedNoHp;
        whatsappForm.remember = true;
    }
});

const sendOtp = () => {
    whatsappForm.post(route('otp.send'), {
        onSuccess: () => {
            otpSent.value = true;
        }
    });
};

const submitWhatsapp = () => {
    if (whatsappForm.remember) {
        localStorage.setItem('remember_no_hp', whatsappForm.no_hp);
    } else {
        localStorage.removeItem('remember_no_hp');
    }

    whatsappForm.post(route('otp.login'));
};

const handleOtpInput = (e, index) => {
    if (e.target.value && index < 5) {
        otpInputs.value[index + 1]?.focus();
    }
    updateWhatsappFormOtp();
};

const handleOtpDelete = (e, index) => {
    if (!e.target.value && index > 0) {
        otpInputs.value[index - 1]?.focus();
    }
    updateWhatsappFormOtp();
};

const handleOtpPaste = (e) => {
    e.preventDefault();
    const pastedData = e.clipboardData.getData('text').replace(/\D/g, '').slice(0, 6).split('');
    if (pastedData.length) {
        pastedData.forEach((char, i) => {
            if (i < 6) otpDigits.value[i] = char;
        });
        updateWhatsappFormOtp();
        const focusIndex = Math.min(pastedData.length, 5);
        if (otpInputs.value[focusIndex]) {
            otpInputs.value[focusIndex].focus();
        }
    }
};

const updateWhatsappFormOtp = () => {
    whatsappForm.otp = otpDigits.value.join('');
};
</script>

<template>
    <div class="space-y-5">
        <!-- Input No HP & Kirim OTP -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">
                Nomor WhatsApp <span class="text-red-700">*</span>
            </label>

            <div class="flex gap-2">
                <input
                    type="text"
                    v-model="whatsappForm.no_hp"
                    placeholder="Contoh: 08123456789"
                    class="flex-1 px-4 py-3 rounded-lg border border-gray-200 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 outline-none transition"
                    :disabled="otpSent"
                    required
                />
                
                <button
                    v-if="!otpSent"
                    type="button"
                    @click="sendOtp"
                    :disabled="whatsappForm.processing"
                    class="px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-medium hover:bg-emerald-700 transition disabled:opacity-50 flex items-center justify-center min-w-[100px]"
                >
                    <svg v-if="whatsappForm.processing" class="animate-spin w-4 h-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span v-else>Kirim OTP</span>
                </button>
                <button
                    v-else
                    type="button"
                    @click="otpSent = false"
                    class="px-4 py-2 bg-gray-200 text-gray-600 rounded-lg text-sm font-medium hover:bg-gray-300 transition"
                >
                    Ubah
                </button>
            </div>
            
            <PesanErrorInput :message="whatsappForm.errors.no_hp" class="text-xs mt-1" />

            <!-- Remember Me -->
            <label class="flex items-center gap-2 text-sm text-gray-600 mt-2 cursor-pointer w-max">
                <input
                    type="checkbox"
                    v-model="whatsappForm.remember"
                    class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-600"
                />
                Ingat Saya
            </label>
        </div>

        <!-- Form Verifikasi OTP -->
        <form v-if="otpSent" @submit.prevent="submitWhatsapp" class="space-y-5">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Kode OTP <span class="text-red-700">*</span>
                </label>

                <!-- Input OTP Berbalok -->
                <div class="flex justify-between gap-2 mt-2">
                    <input
                        v-for="(digit, index) in 6" :key="index"
                        type="text"
                        maxlength="1"
                        v-model="otpDigits[index]"
                        @input="handleOtpInput($event, index)"
                        @keydown.delete="handleOtpDelete($event, index)"
                        @paste="handleOtpPaste"
                        class="w-12 h-14 text-center text-xl font-bold rounded-lg border border-gray-200 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 outline-none transition shadow-sm"
                        ref="otpInputs"
                        :autofocus="index === 0"
                    />
                </div>
                <PesanErrorInput :message="whatsappForm.errors.otp" class="text-xs mt-1" />
            </div>

            <!-- Tombol Verifikasi & Masuk -->
            <button
                type="submit"
                :disabled="whatsappForm.processing"
                class="w-full py-3 rounded-full font-semibold text-white bg-emerald-600 hover:bg-emerald-700 transition disabled:opacity-70 flex items-center justify-center gap-2"
            >
                <svg v-if="whatsappForm.processing" class="animate-spin w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span v-if="!whatsappForm.processing">Verifikasi & Masuk</span>
                <span v-else>Memproses...</span>
            </button>
        </form>

        <!-- Pesan Bantuan -->
        <div v-else class="text-center">
            <p class="text-xs text-gray-400">
                Kami akan mengirimkan kode OTP melalui WhatsApp ke nomor Anda yang terdaftar.
            </p>
        </div>
    </div>
</template>

