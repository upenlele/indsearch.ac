# -*- coding: utf-8 -*-
"""
Spyder Editor

This is a temporary script file.
"""
from selenium import webdriver
from selenium.webdriver.common.keys import Keys
from selenium.webdriver.support.ui import Select
from selenium.webdriver.common.by import By
from selenium.webdriver.chrome.options import Options
import os
import json
import time
from pyvirtualdisplay import Display

# Define browser and set up output options
download_dir=""
options = webdriver.ChromeOptions()
driver = webdriver.Chrome(options=options)

# function to open webpage and login
def open_iis():
    # Open the web page
    driver.get('https://indsearch.ac/')
    # Get element username and pass a value to it
    un='admin'
    user = driver.find_element("name","username")
    user.send_keys(un)
    # Get element password and pass a value to it
    pd='Bavdhan2025@'
    pswd = driver.find_element("name","psd")
    pswd.send_keys(pd)
    # Get element submit button and pass carriage return to it
    btn = driver.find_element("name","submit")
    btn.send_keys(Keys.RETURN)
    # Select program
    prog_name='MBA'
    prog = driver.find_element("name","prog_name")
    prog.send_keys(prog_name)
    # Get element submit button and pass carriage return to it
    btn1 = driver.find_element("name","submit")
    btn1.send_keys(Keys.RETURN)
    time.sleep(2)

# function for downloading dbs
def download_db(db_list):
    url_to_fetch = 'https://indsearch.ac/daily_sql_backup.php'
    driver.get(url_to_fetch)
    for i in db_list:
        # Select inputs and create report
        db_name = i
        db_list = Select(driver.find_element(By.NAME,'DbName'))
        db_list.select_by_value(db_name)
        btn2 = driver.find_element("name","submit")
        btn2.send_keys(Keys.RETURN)
        time.sleep(2)

# Run the daily backup program for all databases
db_list=['indsearch','indsearch_mba','indsearch_bba_ib',
         'indsearch_bms','indsearch_bms_caba',
         'indsearch_bms_ecsc','indsearch_bcom_ba',
         'indsearch_bcom_bfsi','indsearch_bcom_hcm',
         'indsearch_pgdbm','indsearch_pgdcm',
         'indsearch_pgdem','indsearch_pgdfs',
         'indsearch_pgdhrm','indsearch_pgdiem',
         'indsearch_pgdmm','indsearch_pgditsm',
         'indsearch_pgdoscm','indsearch_pgdsmcsr']


open_iis
download_db(db_list)

# Close the browser window
driver.quit()
    
    

