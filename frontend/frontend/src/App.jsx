import { useState } from 'react'
import heroImg from './assets/hero.png'
import reactLogo from './assets/react.svg'
import viteLogo from './assets/vite.svg'
import './App.css'
import Home from './pages/Home'
import Login from './pages/Login'
import Register from './pages/Register'
import TravelEntries from './pages/TravelEntries'
import TravelEntryDetails from './pages/TravelEntryDetails'
import CreateTravelEntry from './pages/CreateTravelEntry'
import EditTravelEntry from './pages/EditTravelEntry'
import Profile from './pages/Profile'
import { Routes, Route } from 'react-router-dom'


function App() {


  return (
    <>
      
      <Routes>
      {/* Public Routes */}
      <Route path="/" element={<Home />} />
      <Route path="/login" element={<Login />} />
      <Route path="/register" element={<Register />} />
      <Route path="/travel-entries" element={<TravelEntries />} />
      <Route
        path="/travel-entries/:id"
        element={<TravelEntryDetails />}
      />

      {/* Protected Routes - We will add protection later */}
      <Route
        path="/travel-entries/create"
        element={<CreateTravelEntry />}
      />
      <Route
        path="/travel-entries/:id/edit"
        element={<EditTravelEntry />}
      />
         <Route path="/profile" element={<Profile />} />
    </Routes>
    </>
  )
}

export default App
