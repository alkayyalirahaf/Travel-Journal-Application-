import { createAsyncThunk, createSlice } from '@reduxjs/toolkit'
import api, { getCsrfCookie } from '../../services/axios'


const initialState = {
    user: null,
    isAuthenticated: false,
    loading: false,
    error: null,

}





export const loginUser = createAsyncThunk(
    'auth/loginUser',
    async (credentials, { rejectWithValue }) => {
        try {
            await getCsrfCookie()

            const response = await api.post('/login', credentials)

            return response.data.user
        }

        catch (error) {
            return rejectWithValue(error.response?.data?.message || 'Login faild')
        }
    }
)





export const registerUser = createAsyncThunk(
    'auth/registerUser',
    async (userData, { rejectWithValue }) => {
        try {
            await getCsrfCookie()

            const response = await api.post('/register', userData)

            return response.data.user

        } catch (error) {
            return rejectWithValue(
                error.response?.data?.message || 'Registration failed'
            )
        }
    }
)



export const logoutUser = createAsyncThunk(
    'auth/logoutUser',
    async (_, { rejectWithValue }) => {
        try {
            await api.post('/logout')
        } catch (error) {
            return rejectWithValue(
                error.response?.data?.message || 'Logout failed'
            )
        }
    }
)



export const getCurrentUser = createAsyncThunk(
    'auth/getCurrentUser',
    async (_, { rejectWithValue }) => {
        try {
            const response = await api.get('/profile')

            return response.data.user

        } catch (error) {
            return rejectWithValue(
                error.response?.data?.message || 'Failed to get user'
            )
        }
    }
)



const authSlice = createSlice({
    name: 'auth',

    initialState,
    reducers: {
        clearError: (state) => {
            state.error = null
        }
    },

    extraReducers: (builder) => {
        builder.addCase(loginUser.pending, (state) => {
            state.loading = true
            state.error = null
        })

        builder.addCase(loginUser.fulfilled, (state, action) => {
            state.loading = false
            state.isAuthenticated = true
            state.user = action.payload
        })

        builder.addCase(loginUser.rejected, (state, action) => {
            state.loading = false
            state.error = action.payload
        })


        builder.addCase(registerUser.pending, (state) => {
            state.loading = true
            state.error = null
        })

        builder.addCase(registerUser.fulfilled, (state, action) => {
            state.loading = false
            state.isAuthenticated = true
            state.user = action.payload
        })

        builder.addCase(registerUser.rejected, (state, action) => {
            state.loading = false
            state.error = action.payload
        })


        builder.addCase(logoutUser.pending, (state) => {
            state.loading = true
            state.error = null
        })

        builder.addCase(logoutUser.fulfilled, (state) => {
            state.loading = false
            state.user = null
            state.isAuthenticated = false
        })

        builder.addCase(logoutUser.rejected, (state, action) => {
            state.loading = false
            state.error = action.payload
        })


        builder.addCase(getCurrentUser.pending, (state) => {
            state.loading = true
        })

        builder.addCase(getCurrentUser.fulfilled, (state, action) => {
            state.loading = false
            state.user = action.payload
            state.isAuthenticated = true
        })

        builder.addCase(getCurrentUser.rejected, (state) => {
            state.loading = false
            state.user = null
            state.isAuthenticated = false
        })
    }


})




export const { clearError } = authSlice.actions

export default authSlice.reducer