# Phase 1 API Test Script
# Start server first: php -S localhost:9000 -t public

Write-Host "Testing ERP-Lite API..." -ForegroundColor Cyan
Write-Host ""

# Test 1: Login
Write-Host "Test 1: POST /api/auth/login" -ForegroundColor Yellow
try {
    $loginBody = @{
        email = 'admin@erp-lite.test'
        password = 'password'
    } | ConvertTo-Json

    $loginResponse = Invoke-RestMethod -Uri 'http://localhost:9000/api/auth/login' `
        -Method POST `
        -Body $loginBody `
        -ContentType 'application/json' `
        -Headers @{ Accept = 'application/json' }
    
    Write-Host "✅ Login successful!" -ForegroundColor Green
    Write-Host "User: $($loginResponse.data.user.name)" -ForegroundColor White
    Write-Host "Token: $($loginResponse.data.token.Substring(0, 20))..." -ForegroundColor White
    
    $token = $loginResponse.data.token
} catch {
    Write-Host "❌ Login failed: $($_.Exception.Message)" -ForegroundColor Red
    exit 1
}

Write-Host ""

# Test 2: Get current user
Write-Host "Test 2: GET /api/auth/me" -ForegroundColor Yellow
try {
    $meResponse = Invoke-RestMethod -Uri 'http://localhost:9000/api/auth/me' `
        -Method GET `
        -Headers @{ 
            Accept = 'application/json'
            Authorization = "Bearer $token"
        }
    
    Write-Host "✅ User info retrieved!" -ForegroundColor Green
    Write-Host "Email: $($meResponse.data.email)" -ForegroundColor White
    Write-Host "Role: $($meResponse.data.role)" -ForegroundColor White
} catch {
    Write-Host "❌ Failed: $($_.Exception.Message)" -ForegroundColor Red
}

Write-Host ""

# Test 3: Get warehouses
Write-Host "Test 3: GET /api/warehouses" -ForegroundColor Yellow
try {
    $warehousesResponse = Invoke-RestMethod -Uri 'http://localhost:9000/api/warehouses' `
        -Method GET `
        -Headers @{ 
            Accept = 'application/json'
            Authorization = "Bearer $token"
        }
    
    Write-Host "✅ Warehouses retrieved!" -ForegroundColor Green
    Write-Host "Total: $($warehousesResponse.meta.total)" -ForegroundColor White
} catch {
    Write-Host "❌ Failed: $($_.Exception.Message)" -ForegroundColor Red
}

Write-Host ""

# Test 4: Create warehouse
Write-Host "Test 4: POST /api/warehouses" -ForegroundColor Yellow
try {
    $warehouseBody = @{
        name = 'Main Warehouse'
        code = 'WH-001'
        address = '123 Storage Street'
        is_active = $true
    } | ConvertTo-Json

    $createResponse = Invoke-RestMethod -Uri 'http://localhost:9000/api/warehouses' `
        -Method POST `
        -Body $warehouseBody `
        -ContentType 'application/json' `
        -Headers @{ 
            Accept = 'application/json'
            Authorization = "Bearer $token"
        }
    
    Write-Host "✅ Warehouse created!" -ForegroundColor Green
    Write-Host "ID: $($createResponse.data.id)" -ForegroundColor White
    Write-Host "Name: $($createResponse.data.name)" -ForegroundColor White
    Write-Host "Code: $($createResponse.data.code)" -ForegroundColor White
} catch {
    Write-Host "❌ Failed: $($_.Exception.Message)" -ForegroundColor Red
}

Write-Host ""
Write-Host "✅ All Phase 1 tests completed!" -ForegroundColor Green
